import zipfile
import xml.etree.ElementTree as ET
import glob
import os
import json
import re

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
ROOT_DIR = os.path.abspath(os.path.join(BASE_DIR, '..', '..'))
podes_dir = os.path.join(ROOT_DIR, 'storage', 'app', 'podes_raw')
files = glob.glob(os.path.join(podes_dir, '*.xlsx'))

# Master list of 15 Kecamatan in Kolaka Utara (uppercase)
KECAMATAN_MASTER = [
    'RANTEANGIN', 'LAMBAI', 'IWOIMENDAA', 'WAWO', 'LASUSUA', 'KATOI',
    'KODEOHA', 'TIWU', 'NGAPA', 'WATUNOHU', 'PAKUE', 'PAKUE TENGAH',
    'PAKUE UTARA', 'BATU PUTIH', 'POREHU', 'TOLALA'
]

NS_MAIN = '{http://schemas.openxmlformats.org/spreadsheetml/2006/main}'
NS_REL = '{http://schemas.openxmlformats.org/officeDocument/2006/relationships}'
NS_PKG_REL = '{http://schemas.openxmlformats.org/package/2006/relationships}'


def col_to_idx(col_str):
    idx = 0
    for ch in col_str:
        idx = idx * 26 + (ord(ch.upper()) - ord('A') + 1)
    return idx


def idx_to_col(idx):
    s = ''
    while idx > 0:
        idx, rem = divmod(idx - 1, 26)
        s = chr(65 + rem) + s
    return s


def split_ref(ref):
    m = re.match(r'^([A-Za-z]+)(\d+)$', ref.strip())
    if not m:
        return None, None
    return m.group(1).upper(), int(m.group(2))


def clean_val(val):
    if val is None:
        return ''
    val = str(val).strip()
    if val == '-' or val == '−':
        return '0'
    return val


def parse_full_table(z, shared_strings, sname, r_id, rel_map):
    target = 'xl/' + rel_map[r_id].lstrip('/')
    stree = ET.fromstring(z.read(target))

    # Build dense cell map: (row_num, col_str) -> value
    cell_map = {}
    row_nums_with_data = set()

    for r in stree.findall(f'.//{NS_MAIN}row'):
        r_num = int(r.attrib.get('r', 0))
        has_val = False
        for c in r.findall(f'{NS_MAIN}c'):
            ref = c.attrib.get('r', '')
            col, _ = split_ref(ref)
            if not col:
                continue
            t = c.attrib.get('t')
            if t == 'inlineStr':
                t_elem = c.find(f'.//{NS_MAIN}t')
                val = t_elem.text if t_elem is not None else None
            else:
                v_elem = c.find(f'{NS_MAIN}v')
                val = v_elem.text if v_elem is not None else None
                if t == 's' and val is not None:
                    val = shared_strings[int(val)]
            if val is not None and str(val).strip() != '':
                cell_map[(r_num, col)] = str(val)
                has_val = True
        if has_val:
            row_nums_with_data.add(r_num)

    if not row_nums_with_data:
        return None

    # Expand merged cells into a separate header-safe map (only propagate text into merged range)
    merged_cell_map = dict(cell_map)
    for m in stree.findall(f'.//{NS_MAIN}mergeCell'):
        ref_range = m.attrib.get('ref', '')
        if ':' not in ref_range:
            continue
        start_ref, end_ref = ref_range.split(':', 1)
        sc, sr = split_ref(start_ref)
        ec, er = split_ref(end_ref)
        if not sc or not ec:
            continue
        top_left_val = cell_map.get((sr, sc))
        if top_left_val is None:
            continue
        s_idx, e_idx = col_to_idx(sc), col_to_idx(ec)
        for rr in range(sr, er + 1):
            for ci in range(s_idx, e_idx + 1):
                merged_cell_map.setdefault((rr, idx_to_col(ci)), top_left_val)

    sorted_rows = sorted(row_nums_with_data)

    # Row 1 (or first non-empty row) is Title
    title_row = sorted_rows[0]
    title = cell_map.get((title_row, 'A'), '')
    if not title and len(sorted_rows) > 1:
        title_row = sorted_rows[1]
        title = cell_map.get((title_row, 'A'), '')
    title = re.sub(r'\s+', ' ', str(title)).strip()

    # Find data start row: where Column A has RANTEANGIN
    data_start_row = None
    for r_num in sorted_rows:
        val_a = str(cell_map.get((r_num, 'A'), '')).strip().upper()
        if 'RANTEANGIN' in val_a:
            data_start_row = r_num
            break

    if data_start_row is None:
        data_start_row = sorted_rows[min(3, len(sorted_rows) - 1)]

    header_row_nums = [r_num for r_num in sorted_rows if title_row < r_num < data_start_row]
    data_row_nums = [r_num for r_num in sorted_rows if r_num >= data_start_row]

    # Collect all columns (excluding A) that appear in headers (after title_row) or in data rows
    active_cols = set()
    for (r_num, col), val in merged_cell_map.items():
        if col == 'A':
            continue
        if r_num in header_row_nums:
            s_val = str(val).strip()
            if s_val and not (s_val.startswith('(') and s_val.endswith(')')):
                active_cols.add(col)
    for (r_num, col), val in cell_map.items():
        if col == 'A':
            continue
        if r_num in data_row_nums and str(val).strip() != '':
            active_cols.add(col)

    cols = sorted(active_cols, key=col_to_idx)

    # Build exact hierarchical column headers using expanded merged_cell_map
    col_headers = {}
    for c in cols:
        h_parts = []
        for r_num in header_row_nums:
            hv = merged_cell_map.get((r_num, c))
            if hv is None:
                continue
            hv_str = re.sub(r'\s{4,}.*$', '', str(hv).replace('\n', ' ').strip())
            hv_str = re.sub(r'\s+', ' ', hv_str).strip()
            if not hv_str or (hv_str.startswith('(') and hv_str.endswith(')')) or hv_str.startswith('['):
                continue
            if hv_str not in h_parts:
                h_parts.append(hv_str)
        col_headers[c] = ' - '.join(h_parts) if h_parts else f"Kolom {c}"

    # Now parse rows by Kecamatan and Desa
    current_kec = None
    seen_kecs = set()
    data_rows = []

    for r_num in data_row_nums:
        val_a = str(cell_map.get((r_num, 'A'), '')).strip()
        if not val_a or val_a.upper() == 'KOLAKA UTARA' or 'KABUPATEN' in val_a.upper():
            continue

        val_a_upper = val_a.upper()
        # A row is a Kecamatan summary row only if it matches KECAMATAN_MASTER AND hasn't already been opened
        is_kec = (val_a_upper in KECAMATAN_MASTER) and (val_a_upper not in seen_kecs)

        if is_kec:
            current_kec = val_a_upper
            seen_kecs.add(current_kec)
            row_data = {c: clean_val(cell_map.get((r_num, c))) for c in cols}
            data_rows.append({
                'kecamatan': current_kec,
                'desa': None,
                'is_total': True,
                'values': row_data
            })
        else:
            row_data = {c: clean_val(cell_map.get((r_num, c))) for c in cols}
            data_rows.append({
                'kecamatan': current_kec or 'UNKNOWN',
                'desa': val_a,
                'is_total': False,
                'values': row_data
            })

    return {
        'sheet': sname,
        'title': title,
        'columns': [{'col': c, 'label': col_headers.get(c, f"Kolom {c}")} for c in cols],
        'rows': data_rows
    }


all_modules_data = {}

for fpath in sorted(files):
    fname = os.path.basename(fpath)
    with zipfile.ZipFile(fpath, 'r') as z:
        shared_strings = []
        if 'xl/sharedStrings.xml' in z.namelist():
            tree = ET.fromstring(z.read('xl/sharedStrings.xml'))
            for si in tree.findall(f'{NS_MAIN}si'):
                text = ''.join(t.text for t in si.findall(f'.//{NS_MAIN}t') if t.text)
                shared_strings.append(text)
        wb_tree = ET.fromstring(z.read('xl/workbook.xml'))
        sheet_map = {}
        for s in wb_tree.findall(f'.//{NS_MAIN}sheet'):
            sheet_map[s.attrib.get('name')] = s.attrib.get(f'{NS_REL}id')
        rels_tree = ET.fromstring(z.read('xl/_rels/workbook.xml.rels'))
        rel_map = {rel.attrib.get('Id'): rel.attrib.get('Target') for rel in rels_tree.findall(f'{NS_PKG_REL}Relationship')}

        module_tables = {}
        for sname, r_id in sheet_map.items():
            if sname == 'MONITORING':
                continue
            parsed_tbl = parse_full_table(z, shared_strings, sname, r_id, rel_map)
            if parsed_tbl:
                module_tables[sname] = parsed_tbl

        all_modules_data[fname] = module_tables
        print(f"Extracted {len(module_tables)} tables from {fname}")

out_path = os.path.join(BASE_DIR, 'podes_all_tables.json')
with open(out_path, 'w', encoding='utf-8') as out:
    json.dump(all_modules_data, out, ensure_ascii=False)
print("All PODES tables written to", out_path)
