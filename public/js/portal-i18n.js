/**
 * Universal Bilingual Translation Engine (ID <-> EN)
 * Translates all static & dynamic DOM text nodes and attributes losslessly,
 * while preserving brand names (Desa Madani, Desa Cantik) and proper nouns.
 */
(function () {
    'use strict';

    const STORAGE_KEY = 'portal_lang';
    const textNodeOrig = new WeakMap();
    let currentLang = 'id';
    let observer = null;
    let isApplying = false;
    let pendingNodes = new Set();
    let flushScheduled = false;

    // 1. Exact phrase dictionary (normalized lowercase -> fluent English)
    const EXACT_PHRASES = {
        // Navigation & Header
        'beranda': 'Home',
        'beranda descan': 'DESCAN Home',
        'data desa': 'Village Data',
        'portal data': 'Data Portal',
        'portal satu data desa': 'One Village Data Portal',
        'ringkasan': 'Summary',
        'ringkasan & agregat': 'Summary & Aggregates',
        'agregat': 'Aggregates',
        'peta': 'Map',
        'peta spasial': 'Spatial Map',
        'desa cantik': 'Desa Cantik',
        'desa cantik (descan)': 'Desa Cantik (DESCAN)',
        'desa madani': 'Desa Madani',
        'profil desa': 'Village Profile',
        'profile desa': 'Village Profile',
        'galeri': 'Gallery',
        'galeri kegiatan': 'Activity Gallery',
        'produk': 'Products',
        'publikasi': 'Publications',
        'tabel': 'Tables',
        'tabel data': 'Data Tables',
        'tabel data per dusun': 'Data Tables by Hamlet',
        'infografis': 'Infographics',
        'tentang': 'About',
        'tentang kami': 'About Us',
        'kontak': 'Contact',
        'kontak & panduan': 'Contact & Guide',
        'masuk': 'Sign In',
        'login': 'Sign In',
        'login admin': 'Admin Login',
        'keluar': 'Sign Out',
        'logout': 'Sign Out',
        'kembali': 'Back',
        'kembali ke beranda': 'Back to Home',
        'kembali ke desa madani': 'Back to Desa Madani',
        'pusat bantuan': 'Help Center',
        'tanya naladani': 'Ask Naladani',
        'tanya ai data': 'Ask Data AI',

        // Portal Home (/portal) Hero, About & PODES Cards
        'desa madani kabupaten kolaka utara - portal satu data & analitik podes 2025': 'Desa Madani Kolaka Utara Regency - One Data Portal & PODES 2025 Analytics',
        'membangun kolaka utara': 'Building Kolaka Utara',
        'dari desa madani': 'From Desa Madani',
        'program': 'The',
        'desa dengan manajemen data akurat, dinamis dan terintegrasi': 'Village with Accurate, Dynamic, and Integrated Data Management',
        ') memperkuat pembinaan desa cinta statistik di kabupaten kolaka utara melalui sinergi bps dan pemangku kepentingan untuk perencanaan pembangunan.': ') program strengthens Desa Cinta Statistik coaching in Kolaka Utara Regency through synergy between BPS and stakeholders for development planning.',
        'menghadirkan portal satu data desa yang sejalan dengan asta cita ke-6 untuk pembangunan yang dimulai dari desa dan dari bawah untuk pemerataan ekonomi dan pemberantasan kemiskinan.': 'Delivering a One Village Data Portal aligned with the 6th Asta Cita for development starting from the village and from the grassroots for economic equity and poverty eradication.',
        '110 km panjang wilayah': '110 km Corridor Length',
        'data utama potensi desa kabupaten kolaka utara tahun 2025': 'Key Village Potential Data of Kolaka Utara Regency 2025',
        'indikator utama potensi desa meliputi wilayah administrasi, kependudukan, ekonomi rakyat, layanan dasar, dan elektrifikasi desa.': 'Key Village Potential indicators cover administrative areas, population, community economy, basic services, and village electrification.',
        'wilayah administrasi': 'Administrative Area',
        'jumlah penduduk': 'Total Population',
        'ekonomi & industri': 'Economy & Industry',
        'pendidikan & kesehatan': 'Education & Health',
        'elektrifikasi pln': 'PLN Electrification',
        'potensi desa se-kabupaten kolaka utara': 'Village Potential Across Kolaka Utara Regency',
        'eksplorasi potensi unggulan desa dengan karakteristik lanskap alam, pantai, dan sentra komoditas unggulan daerah.': 'Explore leading village potentials featuring natural landscapes, coastlines, and regional commodity centers.',
        'ibukota kabupaten': 'Regency Capital',
        'akses terpadu data potensi desa kabupaten kolaka utara': 'Integrated Access to Kolaka Utara Regency Village Potential Data',
        'akses portal data untuk meninjau peta tematik interaktif 15 kecamatan, analisis komparatif indikator pembangunan wilayah, serta statistik resmi pendataan potensi desa (podes) bps kabupaten kolaka utara.': 'Access the Data Portal to explore interactive thematic maps of 15 districts, comparative regional development indicators, and official Village Potential Statistics (PODES) from BPS Kolaka Utara Regency.',

        // Showcase Descriptions
        'danau alami air jernih biru toska, tebing karst megah, hutan lindung tropis, dan perkebunan kakao rakyat.': 'Natural crystal-clear turquoise lake, majestic karst cliffs, tropical protected forest, and smallholder cocoa plantations.',
        'pusat perkantoran pemkab, layanan rsud djafar harun, perbankan, sentra kuliner olahan cokelat, dan perdagangan.': 'Regency government center, Djafar Harun Regional Hospital services, banking, chocolate culinary center, and trade.',
        'sentra wisata bahari pantai berova, bumdes pengelola tiket & kios kuliner, perikanan tangkap, dan perkebunan kakao.': 'Berova Beach marine tourism center, BUMDes ticket & culinary kiosks management, capture fisheries, and cocoa plantations.',
        'destinasi kuliner populer ayam bakar tiup-tiup (rm rauk bambu) di jalur lintas trans-sulawesi, sentra perkebunan kakao, dan pesisir teluk bone.': 'Popular culinary destination Ayam Bakar Tiup-Tiup (RM Rauk Bambu) on the Trans-Sulawesi highway, cocoa plantation center, and Teluk Bone coast.',
        'pesona air terjun pelangi (air terjun tinuna) bertingkat di tengah hutan tropis asri, ekowisata pegunungan, dan sentra cengkeh-kakao.': 'The charm of multi-tiered Air Terjun Pelangi (Air Terjun Tinuna) amid lush tropical forest, mountain ecotourism, and clove-cocoa centers.',

        // Profile Desa & DESCAN
        'pimpinan daerah & pemerintah desa': 'Regional Leadership & Village Government',
        'pimpinan daerah & kepala desa': 'Regional Leadership & Village Head',
        'bupati': 'Regent',
        'wakil bupati': 'Vice Regent',
        'kepala desa': 'Village Head',
        'foto bupati': 'Regent Photo',
        'foto wakil bupati': 'Vice Regent Photo',
        'foto kepala desa': 'Village Head Photo',
        'produk data & inovasi': 'Data Products & Innovation',
        'produk statistik & inovasi desa': 'Village Statistical Products & Innovation',
        'akses cepat publikasi desa, tabel data per dusun, dan infografis resmi hasil pembinaan desa cinta statistik.': 'Quick access to village publications, hamlet data tables, and official infographics from the Desa Cinta Statistik program.',
        'lihat semua produk': 'View All Products',
        'publikasi desa': 'Village Publications',
        'monografi & publikasi statistik': 'Monograph & Statistical Publications',
        'dokumen profil statistik, monografi desa, dan ringkasan data sektoral resmi desa.': 'Statistical profile documents, village monographs, and official village sectoral data summaries.',
        'buka publikasi': 'Open Publications',
        'lihat tabel data': 'View Data Tables',
        'infografis desa': 'Village Infographics',
        'visualisasi data & potensi': 'Data Visualization & Potential',
        'sajian visual ringkas mengenai kependudukan, potensi unggulan, dan capaian pembangunan desa.': 'Concise visual presentation of population, key potentials, and village development achievements.',
        'lihat infografis': 'View Infographics',
        'tabulasi data wilayah & penduduk': 'Area & Population Data Tabulation',
        'rincian data terstandar tingkat dusun yang terintegrasi untuk kebutuhan perencanaan desa.': 'Standardized hamlet-level data details integrated for village planning needs.',
        'dokumentasi video': 'Video Documentation',
        'video profil desa': 'Village Profile Video',
        'peta lokasi kantor desa': 'Village Office Location Map',
        'titik lokasi kantor desa': 'Village Office Location Point',
        'buka google maps': 'Open Google Maps',
        'alur pembinaan & satu data desa': 'Coaching Flow & One Village Data',
        'tahapan program': 'Program Stages',
        'keunggulan desa': 'Village Advantages',
        'potensi desa': 'Village Potential',
        'sorotan desa': 'Village Highlights',
        'detail': 'Details',

        // Produk & Data Portal
        'produk statistik & diseminasi sdi': 'Statistical Products & SDI Dissemination',
        'produk desa: publikasi, tabel data per dusun & infografis': 'Village Products: Publications, Hamlet Data Tables & Infographics',
        'semua kategori': 'All Categories',
        'semua tahun': 'All Years',
        'semua kecamatan': 'All Districts',
        'semua desa': 'All Villages',
        'semua sektor': 'All Sectors',
        'semua': 'All',
        'reset': 'Reset',
        'grid view': 'Grid View',
        'list view': 'List View',
        'lihat penuh': 'View Full',
        'unduh': 'Download',
        'download': 'Download',
        'baca selengkapnya': 'Read More',
        'selengkapnya': 'Learn More',
        'subjek': 'Subject',
        'indikator': 'Indicator',
        'rincian indikator': 'Indicator Details',
        'interpretasi': 'Interpretation',
        'interpretasi data': 'Data Interpretation',
        'sumber': 'Source',
        'sumber data': 'Data Source',
        'kecamatan': 'District',
        'desa': 'Village',
        'kelurahan': 'Urban Village',
        'dusun': 'Hamlet',
        'kabupaten': 'Regency',
        'kabupaten kolaka utara': 'Kolaka Utara Regency',
        'luas wilayah': 'Area Size',
        'kepadatan penduduk': 'Population Density',
        'jumlah dusun': 'Number of Hamlets',
        'jumlah kk': 'Number of Households',
        'kepala keluarga': 'Households',
        'belum ada publikasi yang diunggah': 'No publications uploaded yet',
        'belum ada infografis yang dipublikasikan untuk desa ini.': 'No infographics published for this village yet.',
        'tidak ada publikasi yang sesuai filter': 'No publications match the filter',

        // Naladani & Contact
        'asisten data & informasi desa madani': 'Desa Madani Data & Information Assistant',
        'asisten data & informasi desa cantik': 'Desa Cantik Data & Information Assistant',
        'halo, saya naladani.': 'Hello, I am Naladani.',
        'kirim': 'Send',
        'tutup': 'Close',
        'tutup naladani': 'Close Naladani',
        'tutup pusat bantuan': 'Close Help Center',
        'alamat:': 'Address:',
        'telp:': 'Phone:',
        'mailbox:': 'Mailbox:',
        'website:': 'Website:',
        'email:': 'Email:',
        'layanan:': 'Service Hours:',
        'cari judul atau ringkasan publikasi...': 'Search publication title or summary...',
        'ketik pertanyaan anda untuk naladani...': 'Type your question for Naladani...',
        'tulis pertanyaan (mis. jumlah umkm di porehu)...': 'Write a question (e.g. number of MSMEs in Porehu)...',
        'badan pusat statistik kabupaten kolaka utara': 'Statistics Indonesia (BPS) of Kolaka Utara Regency',
        'silakan hubungi tim sekretariat satu data bps kolaka utara jika anda membutuhkan asistensi pengisian kuesioner atau integrasi dataset desa:': 'Please contact the BPS Kolaka Utara One Data secretariat team if you need assistance with questionnaires or village dataset integration:',
        'silakan hubungi tim sekretariat satu data bps kolaka utara jika anda membutuhkan asistensi pembinaan desa cantik atau integrasi dataset desa:': 'Please contact the BPS Kolaka Utara One Data secretariat team if you need assistance with Desa Cantik coaching or village dataset integration:',
        'cari': 'Search',
        'pilih': 'Select',
        'simpan': 'Save',
        'batal': 'Cancel',
        'hapus': 'Delete',
        'edit': 'Edit',
        'tambah': 'Add',
        'ya': 'Yes',
        'tidak': 'No',
        'ada': 'Available',
        'tidak ada': 'None',
        'tahun': 'Year',
        'total': 'Total',
        'kategori': 'Category',
        'keterangan': 'Notes',
        'aksi': 'Action',
        'status': 'Status',
        'mandiri': 'Independent',
        'berkembang': 'Developing',
        'maju': 'Advanced',
        'tertinggal': 'Underdeveloped',
        'wisata': 'Tourism',
        'desa wisata': 'Tourism Village',
        'jadwal': 'Schedule',
        'fasilitas': 'Facilities',
        'galeri foto': 'Photo Gallery',
        'lokasi': 'Location',
        'peta wilayah': 'Area Map'
    };

    // 2. Multi-word phrase rules (longest first)
    const PHRASE_RULES = [
        ['badan pusat statistik kabupaten kolaka utara', 'Statistics Indonesia (BPS) of Kolaka Utara Regency'],
        ['program desa cinta statistik', 'Desa Cinta Statistik Program'],
        ['tabel data per dusun', 'Data Tables by Hamlet'],
        ['peta lokasi kantor desa', 'Village Office Location Map'],
        ['titik lokasi kantor desa', 'Village Office Location Point'],
        ['produk statistik & inovasi desa', 'Village Statistical Products & Innovation'],
        ['pimpinan daerah & pemerintah desa', 'Regional Leadership & Village Government'],
        ['pendataan potensi desa', 'Village Potential Data Collection'],
        ['potensi desa', 'Village Potential'],
        ['wilayah administrasi', 'Administrative Area'],
        ['kepala keluarga', 'households'],
        ['luas wilayah', 'area size'],
        ['jumlah penduduk', 'total population'],
        ['kepadatan penduduk', 'population density'],
        ['jumlah dusun', 'number of hamlets'],
        ['rasio jenis kelamin', 'sex ratio'],
        ['listrik pln', 'PLN electricity'],
        ['pelanggan listrik', 'electricity customers'],
        ['fasilitas kesehatan', 'health facilities'],
        ['unit usaha bumdes', 'BUMDes business units'],
        ['penggerak ekonomi desa', 'drivers of the village economy'],
        ['satu data indonesia', 'One Data Indonesia'],
        ['satu data desa', 'One Village Data'],
        ['satu data', 'One Data'],
        ['senin - jumat', 'Monday - Friday'],
        ['belum ada', 'not yet available'],
        ['tidak ada', 'no'],
        ['yang tersedia', 'available'],
        ['secara langsung', 'directly'],
        ['berdasarkan', 'based on'],
        ['kabupaten kolaka utara', 'Kolaka Utara Regency'],
        ['kab. kolaka utara', 'Kolaka Utara Regency'],
        ['pemerataan ekonomi', 'economic equity'],
        ['pemberantasan kemiskinan', 'poverty eradication'],
        ['perencanaan pembangunan', 'development planning'],
        ['pemangku kepentingan', 'stakeholders'],
        ['pembangunan wilayah', 'regional development'],
        ['indikator pembangunan', 'development indicators'],
        ['analisis komparatif', 'comparative analysis'],
        ['peta tematik interaktif', 'interactive thematic map'],
        ['di seluruh kecamatan', 'across all districts'],
        ['di kabupaten kolaka utara', 'in Kolaka Utara Regency'],
        ['tersebar di', 'spread across'],
        ['kecamatan resmi', 'official districts'],
        ['perkebunan kakao rakyat', 'smallholder cocoa plantations'],
        ['perkebunan kakao', 'cocoa plantations'],
        ['hutan lindung tropis', 'tropical protected forest'],
        ['tebing karst megah', 'majestic karst cliffs'],
        ['air jernih biru toska', 'crystal-clear turquoise water'],
        ['danau alami', 'natural lake'],
        ['terintegrasi sistem digital', 'integrated with digital systems'],
        ['perencanaan desa', 'village planning'],
        ['pembangunan desa', 'village development'],
        ['masyarakat desa', 'village community'],
        ['pemerintah desa', 'village government'],
        ['perangkat desa', 'village officials'],
        ['agen statistik', 'statistical agents'],
        ['data sektoral', 'sectoral data'],
        ['potensi unggulan', 'key potential'],
        ['komoditas unggul', 'leading commodities'],
        ['komoditas unggulan daerah', 'leading regional commodities'],
        ['lanskap alam', 'natural landscapes'],
        ['pertanian & perkebunan', 'agriculture & plantations'],
        ['perikanan & kelautan', 'fisheries & marine'],
        ['pendidikan & kesehatan', 'education & health'],
        ['infrastruktur & konektivitas', 'infrastructure & connectivity'],
        ['bencana & lingkungan', 'disasters & environment'],
        ['ekonomi & umkm', 'economy & MSMEs'],
        ['kependudukan & sosial', 'population & social'],
        ['silakan hubungi', 'please contact'],
        ['jika anda membutuhkan', 'if you need'],
        ['klik salah satu', 'click any'],
        ['klik untuk buka di webgis', 'Click to open in WebGIS'],
        ['untuk membuka', 'to open'],
        ['untuk melihat', 'to view'],
        ['untuk mengunduh', 'to download'],
        ['meninjau', 'review']
    ];

    // 3. Word-level dictionary for remaining Indonesian words
    const WORD_MAP = {
        'membangun': 'building',
        'memperkuat': 'strengthening',
        'menghadirkan': 'delivering',
        'mendukung': 'supporting',
        'meliputi': 'covering',
        'mencakup': 'covering',
        'didukung': 'supported by',
        'dimulai': 'started',
        'sejalan': 'aligned',
        'eksplorasi': 'exploration',
        'karakteristik': 'characteristics',
        'sinergi': 'synergy',
        'pembinaan': 'coaching',
        'binaan': 'assisted',
        'dan': 'and',
        'atau': 'or',
        'di': 'in',
        'ke': 'to',
        'dari': 'from',
        'untuk': 'for',
        'yang': 'that',
        'dengan': 'with',
        'pada': 'on',
        'dalam': 'in',
        'serta': 'as well as',
        'tentang': 'about',
        'seputar': 'around',
        'melalui': 'through',
        'bersama': 'together with',
        'oleh': 'by',
        'sebagai': 'as',
        'adalah': 'is',
        'merupakan': 'is',
        'menjadi': 'becomes',
        'memiliki': 'has',
        'terdapat': 'there are',
        'mengenai': 'regarding',
        'terkait': 'related to',
        'seluruh': 'all',
        'semua': 'all',
        'setiap': 'every',
        'beberapa': 'several',
        'lainnya': 'others',
        'lain': 'other',
        'ini': 'this',
        'itu': 'that',
        'tersebut': 'said',
        'sini': 'here',
        'bawah': 'grassroots',
        'anda': 'you',
        'kami': 'we',
        'kita': 'we',
        'saya': 'I',
        'apa': 'what',
        'saja': 'only',
        'berapa': 'how many',
        'bagaimana': 'how',
        'mana': 'which',
        'siapa': 'who',
        'kapan': 'when',
        'dimana': 'where',
        'jumlah': 'total',
        'total': 'total',
        'rata': 'average',
        'persentase': 'percentage',
        'rasio': 'ratio',
        'panjang': 'length',
        'luas': 'area',
        'wilayah': 'region',
        'penduduk': 'population',
        'jiwa': 'people',
        'warga': 'residents',
        'keluarga': 'families',
        'masyarakat': 'community',
        'laki-laki': 'male',
        'perempuan': 'female',
        'kecamatan': 'District',
        'kabupaten': 'Regency',
        'provinsi': 'Province',
        'dusun': 'Hamlet',
        'kantor': 'Office',
        'pemerintah': 'Government',
        'pimpinan': 'Leadership',
        'daerah': 'Regional',
        'kepala': 'Head',
        'bupati': 'Regent',
        'wakil': 'Vice',
        'tahun': 'Year',
        'bulan': 'Month',
        'hari': 'Day',
        'jam': 'Hour',
        'tanggal': 'Date',
        'data': 'data',
        'statistik': 'statistics',
        'sektoral': 'sectoral',
        'indikator': 'indicator',
        'rincian': 'details',
        'subjek': 'subject',
        'kategori': 'category',
        'tabel': 'table',
        'grafik': 'chart',
        'peta': 'map',
        'lokasi': 'location',
        'titik': 'point',
        'alamat': 'address',
        'kode': 'code',
        'pos': 'postal',
        'telp': 'phone',
        'telepon': 'phone',
        'kontak': 'contact',
        'panduan': 'guide',
        'bantuan': 'help',
        'layanan': 'service',
        'informasi': 'information',
        'dokumentasi': 'documentation',
        'publikasi': 'publication',
        'monografi': 'monograph',
        'infografis': 'infographic',
        'galeri': 'gallery',
        'kegiatan': 'activity',
        'foto': 'photo',
        'gambar': 'image',
        'video': 'video',
        'profil': 'profile',
        'produk': 'product',
        'inovasi': 'innovation',
        'unggulan': 'featured',
        'potensi': 'potential',
        'keunggulan': 'advantages',
        'tahapan': 'stages',
        'alur': 'flow',
        'program': 'program',
        'modul': 'module',
        'portal': 'portal',
        'beranda': 'home',
        'menu': 'menu',
        'utama': 'main',
        'resmi': 'official',
        'terbaru': 'latest',
        'lengkap': 'complete',
        'ringkas': 'concise',
        'ringkasan': 'summary',
        'akurat': 'accurate',
        'terstandar': 'standardized',
        'terintegrasi': 'integrated',
        'terpadu': 'integrated',
        'dinamis': 'dynamic',
        'aktif': 'active',
        'mandiri': 'independent',
        'berkembang': 'developing',
        'maju': 'advanced',
        'produktif': 'productive',
        'ekonomi': 'economy',
        'industri': 'industry',
        'perdagangan': 'trade',
        'perbankan': 'banking',
        'kuliner': 'culinary',
        'perkantoran': 'offices',
        'pusat': 'center',
        'sentra': 'center',
        'sosial': 'social',
        'budaya': 'culture',
        'lokal': 'local',
        'pendidikan': 'education',
        'sekolah': 'schools',
        'kesehatan': 'health',
        'pekerjaan': 'occupation',
        'pertanian': 'agriculture',
        'perkebunan': 'plantation',
        'perikanan': 'fisheries',
        'tangkap': 'capture',
        'peternakan': 'livestock',
        'pariwisata': 'tourism',
        'wisata': 'tourism',
        'bahari': 'marine',
        'pantai': 'beach',
        'pesisir': 'coast',
        'pegunungan': 'mountains',
        'hutan': 'forest',
        'danau': 'lake',
        'air': 'water',
        'tebing': 'cliff',
        'infrastruktur': 'infrastructure',
        'lingkungan': 'environment',
        'bencana': 'disaster',
        'keamanan': 'security',
        'komunikasi': 'communication',
        'transportasi': 'transportation',
        'energi': 'energy',
        'elektrifikasi': 'electrification',
        'listrik': 'electricity',
        'sinyal': 'signal',
        'akses': 'access',
        'cari': 'search',
        'pencarian': 'search',
        'pilih': 'select',
        'tampilkan': 'show',
        'menampilkan': 'showing',
        'lihat': 'view',
        'buka': 'open',
        'tutup': 'close',
        'kirim': 'send',
        'unduh': 'download',
        'simpan': 'save',
        'ubah': 'change',
        'edit': 'edit',
        'hapus': 'delete',
        'tambah': 'add',
        'tambahkan': 'add',
        'kembali': 'back',
        'lanjut': 'next',
        'selesai': 'completed',
        'proses': 'in progress',
        'status': 'status',
        'sumber': 'source',
        'catatan': 'notes',
        'keterangan': 'description',
        'deskripsi': 'description',
        'judul': 'title',
        'nama': 'name',
        'nomor': 'number',
        'daftar': 'list',
        'masuk': 'sign in',
        'keluar': 'sign out',
        'dokumen': 'document',
        'berkas': 'file',
        'halaman': 'page',
        'bagian': 'section',
        'kolom': 'column',
        'baris': 'row',
        'unit': 'units',
        'buah': 'units',
        'orang': 'people',
        'rakyat': 'community'
    };

    function preserveCase(source, replacement) {
        if (!source) return replacement;
        if (source === source.toUpperCase() && source.length > 1) {
            return replacement.toUpperCase();
        }
        if (source[0] === source[0].toUpperCase() && source[0] !== source[0].toLowerCase()) {
            return replacement.charAt(0).toUpperCase() + replacement.slice(1);
        }
        return replacement;
    }

    function escapeRegex(str) {
        return str.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    function protectProperNouns(text) {
        const tokens = [];
        const stash = (val) => {
            const key = `__PN_${tokens.length}__`;
            tokens.push(val);
            return key;
        };

        let out = text;

        // Protect brand names: DESA MADANI, Desa Madani, Desa Cantik, Desa Cinta Statistik
        out = out.replace(/\b(DESA\s+MADANI|Desa\s+Madani|DESA\s+CANTIK|Desa\s+Cantik|Desa\s+Cinta\s+Statistik)\b/g, (m) => stash(m));

        // Protect "Desa <ProperName>" and "Kelurahan <ProperName>" (not generic "desa ini", "desa binaan", "desa wisata", "desa dan")
        const nonVillageWords = /^(ini|itu|tersebut|binaan|wisata|dan|atau|di|ke|dari|untuk|yang|dengan|resmi|unggulan|mandiri|berkembang|maju|tertinggal|se-kabupaten|se)$/i;
        out = out.replace(/\b(Desa|Kelurahan)\s+([A-Z][A-Za-zÀ-ÿ0-9\-]+(?:\s+[A-Z][A-Za-zÀ-ÿ0-9\-]+)?)/g, (full, prefix, name) => {
            const firstWord = name.split(/\s+/)[0];
            if (nonVillageWords.test(firstWord)) return full;
            return stash(full);
        });

        // Convert "Kecamatan <Name>" -> "<Name> District" and protect
        out = out.replace(/\bKecamatan\s+([A-Z][A-Za-zÀ-ÿ0-9\-]+(?:\s+[A-Z][A-Za-zÀ-ÿ0-9\-]+)?)/g, (_, name) => {
            return stash(name + ' District');
        });

        // Protect geographic & proper names
        out = out.replace(/\b(Teluk\s+Bone|TELUK\s+BONE|Asta\s+Cita|Kolaka\s+Utara|Danau\s+Biru|Pantai\s+Berova|Ayam\s+Bakar\s+Tiup-Tiup|Ayam\s+Tiup-Tiup|RM\s+Rauk\s+Bambu|Air\s+Terjun\s+Pelangi|Air\s+Terjun\s+Tinuna|RSUD\s+Djafar\s+Harun|Trans-Sulawesi|Naladani|BUMDes|PODES|DESCAN)\b/g, (m) => stash(m));

        return {
            text: out,
            restore: (str) => str.replace(/__PN_(\d+)__/g, (_, idx) => tokens[Number(idx)] ?? '')
        };
    }

    function translateTextToEn(raw) {
        if (!raw || typeof raw !== 'string') return raw;
        const trimmed = raw.trim();
        if (!trimmed) return raw;

        // Skip pure numbers, punctuation, emails, URLs, coordinates
        if (/^[\d\s.,:%+\-–—/()•·|°'"!?]+$/.test(trimmed)) return raw;
        if (/^(https?:\/\/|mailto:|www\.)/i.test(trimmed)) return raw;

        const leadingWs = raw.match(/^\s*/)[0];
        const trailingWs = raw.match(/\s*$/)[0];
        const normalized = trimmed.replace(/\s+/g, ' ');
        const lower = normalized.toLowerCase();

        // 1. Exact phrase match (highest quality)
        if (Object.prototype.hasOwnProperty.call(EXACT_PHRASES, lower)) {
            return leadingWs + preserveCase(normalized, EXACT_PHRASES[lower]) + trailingWs;
        }

        // 2. Protect brand names & proper nouns
        const protectedData = protectProperNouns(normalized);
        let out = protectedData.text;

        // 3. Multi-word phrase rules (longest first)
        for (let i = 0; i < PHRASE_RULES.length; i++) {
            const [idPhrase, enPhrase] = PHRASE_RULES[i];
            const re = new RegExp('(^|[^a-zA-ZÀ-ÿ0-9_])(' + escapeRegex(idPhrase) + ')(?=[^a-zA-ZÀ-ÿ0-9_]|$)', 'gi');
            out = out.replace(re, function (_, prefix, matched) {
                return prefix + preserveCase(matched, enPhrase);
            });
        }

        // 4. Word-level replacement for remaining Indonesian words (skip __PN_n__ tokens)
        out = out.replace(/\b([a-zA-Z]+(?:-[a-zA-Z]+)?)\b/g, function (word) {
            if (/^__PN_\d+__$/.test(word)) return word;
            const wLower = word.toLowerCase();
            if (Object.prototype.hasOwnProperty.call(WORD_MAP, wLower)) {
                return preserveCase(word, WORD_MAP[wLower]);
            }
            return word;
        });

        out = protectedData.restore(out);
        return leadingWs + out + trailingWs;
    }

    function shouldSkipElement(el) {
        if (!el || el.nodeType !== 1) return true;
        const tag = String(el.tagName || '').toUpperCase();
        if (['SCRIPT', 'STYLE', 'NOSCRIPT', 'TEXTAREA', 'CODE', 'PRE', 'CANVAS'].includes(tag)) {
            return true;
        }
        if (el.hasAttribute('data-no-i18n')) return true;
        if (el.id === 'btnLangID' || el.id === 'btnLangEN' || el.id === 'btnFloatLangID' || el.id === 'btnFloatLangEN') {
            return true;
        }
        if (el.isContentEditable) return true;
        return false;
    }

    function processTextNode(node, lang) {
        if (!node || node.nodeType !== 3) return;
        const parent = node.parentElement;
        if (shouldSkipElement(parent)) return;

        if (lang === 'en') {
            if (!textNodeOrig.has(node)) {
                textNodeOrig.set(node, node.nodeValue);
            }
            const orig = textNodeOrig.get(node);
            const translated = translateTextToEn(orig);
            if (node.nodeValue !== translated) {
                node.nodeValue = translated;
            }
        } else {
            if (textNodeOrig.has(node)) {
                const orig = textNodeOrig.get(node);
                if (node.nodeValue !== orig) {
                    node.nodeValue = orig;
                }
            }
        }
    }

    const TRANSLATABLE_ATTRS = ['placeholder', 'title', 'aria-label', 'alt'];

    function processElementAttrs(el, lang) {
        if (shouldSkipElement(el)) return;

        TRANSLATABLE_ATTRS.forEach(function (attr) {
            const origAttr = 'data-i18n-orig-' + attr;
            if (lang === 'en') {
                if (el.hasAttribute(attr)) {
                    if (!el.hasAttribute(origAttr)) {
                        el.setAttribute(origAttr, el.getAttribute(attr));
                    }
                    const origVal = el.getAttribute(origAttr);
                    const enVal = translateTextToEn(origVal);
                    if (el.getAttribute(attr) !== enVal) {
                        el.setAttribute(attr, enVal);
                    }
                }
            } else if (el.hasAttribute(origAttr)) {
                const origVal = el.getAttribute(origAttr);
                if (el.getAttribute(attr) !== origVal) {
                    el.setAttribute(attr, origVal);
                }
            }
        });

        if (el.tagName === 'INPUT' && ['button', 'submit', 'reset'].includes((el.type || '').toLowerCase())) {
            const origAttr = 'data-i18n-orig-value';
            if (lang === 'en') {
                if (!el.hasAttribute(origAttr)) {
                    el.setAttribute(origAttr, el.value || '');
                }
                const enVal = translateTextToEn(el.getAttribute(origAttr));
                if (el.value !== enVal) el.value = enVal;
            } else if (el.hasAttribute(origAttr)) {
                el.value = el.getAttribute(origAttr);
            }
        }
    }

    function walkAndApply(root, lang) {
        if (!root) return;
        if (root.nodeType === 3) {
            processTextNode(root, lang);
            return;
        }
        if (root.nodeType !== 1 && root.nodeType !== 9) return;
        const startEl = root.nodeType === 9 ? root.body : root;
        if (!startEl) return;

        if (startEl.nodeType === 1) {
            if (shouldSkipElement(startEl)) return;
            processElementAttrs(startEl, lang);
        }

        const walker = document.createTreeWalker(
            startEl,
            NodeFilter.SHOW_ELEMENT | NodeFilter.SHOW_TEXT,
            {
                acceptNode: function (node) {
                    if (node.nodeType === 1) {
                        return shouldSkipElement(node)
                            ? NodeFilter.FILTER_REJECT
                            : NodeFilter.FILTER_ACCEPT;
                    }
                    return NodeFilter.FILTER_ACCEPT;
                }
            }
        );

        let cur = walker.nextNode();
        while (cur) {
            if (cur.nodeType === 3) {
                processTextNode(cur, lang);
            } else if (cur.nodeType === 1) {
                processElementAttrs(cur, lang);
            }
            cur = walker.nextNode();
        }
    }

    function updateDocumentTitle(lang) {
        const origTitleAttr = 'data-i18n-orig-doc-title';
        const htmlEl = document.documentElement;
        if (lang === 'en') {
            if (!htmlEl.hasAttribute(origTitleAttr)) {
                htmlEl.setAttribute(origTitleAttr, document.title || '');
            }
            document.title = translateTextToEn(htmlEl.getAttribute(origTitleAttr));
            htmlEl.setAttribute('lang', 'en');
        } else {
            if (htmlEl.hasAttribute(origTitleAttr)) {
                document.title = htmlEl.getAttribute(origTitleAttr);
            }
            htmlEl.setAttribute('lang', 'id');
        }
    }

    function updateToggleButtons(lang) {
        const pairs = [
            ['btnLangID', 'btnLangEN', 'px-2 py-0.5'],
            ['btnFloatLangID', 'btnFloatLangEN', 'px-2.5 py-1']
        ];
        pairs.forEach(function ([idKey, enKey, padCls]) {
            const btnID = document.getElementById(idKey);
            const btnEN = document.getElementById(enKey);
            if (!btnID && !btnEN) return;
            const activeCls = padCls + ' rounded-full bg-[#3B4D3B] text-white shadow-2xs transition-all cursor-pointer font-bold text-[11px]';
            const idleCls = padCls + ' rounded-full text-slate-600 hover:text-[#0b2545] transition-all cursor-pointer font-bold text-[11px]';
            if (lang === 'en') {
                if (btnEN) btnEN.className = activeCls;
                if (btnID) btnID.className = idleCls;
            } else {
                if (btnID) btnID.className = activeCls;
                if (btnEN) btnEN.className = idleCls;
            }
        });
    }

    function flushPendingMutations() {
        flushScheduled = false;
        if (currentLang !== 'en' || pendingNodes.size === 0) {
            pendingNodes.clear();
            return;
        }
        const nodes = Array.from(pendingNodes);
        pendingNodes.clear();
        isApplying = true;
        try {
            nodes.forEach(function (n) {
                if (n && n.isConnected) {
                    walkAndApply(n, 'en');
                }
            });
        } finally {
            isApplying = false;
        }
    }

    function ensureObserver() {
        if (observer || typeof MutationObserver === 'undefined' || !document.body) return;
        observer = new MutationObserver(function (mutations) {
            if (isApplying || currentLang !== 'en') return;
            mutations.forEach(function (m) {
                if (m.type === 'childList') {
                    m.addedNodes.forEach(function (node) {
                        if (node.nodeType === 1 || node.nodeType === 3) {
                            pendingNodes.add(node);
                        }
                    });
                } else if (m.type === 'characterData' && m.target) {
                    const txt = m.target;
                    const parent = txt.parentElement;
                    if (!shouldSkipElement(parent)) {
                        if (!textNodeOrig.has(txt) || textNodeOrig.get(txt) !== txt.nodeValue) {
                            const enPrev = textNodeOrig.has(txt) ? translateTextToEn(textNodeOrig.get(txt)) : null;
                            if (txt.nodeValue !== enPrev) {
                                textNodeOrig.set(txt, txt.nodeValue);
                                pendingNodes.add(txt);
                            }
                        }
                    }
                }
            });
            if (pendingNodes.size > 0 && !flushScheduled) {
                flushScheduled = true;
                requestAnimationFrame(flushPendingMutations);
            }
        });
        observer.observe(document.body, {
            childList: true,
            subtree: true,
            characterData: true
        });
    }

    window.setPortalLanguage = function (lang) {
        const nextLang = lang === 'en' ? 'en' : 'id';
        currentLang = nextLang;
        try {
            localStorage.setItem(STORAGE_KEY, nextLang);
        } catch (e) {}

        updateToggleButtons(nextLang);
        updateDocumentTitle(nextLang);

        isApplying = true;
        try {
            if (document.body) {
                walkAndApply(document.body, nextLang);
            }
        } finally {
            isApplying = false;
        }

        if (nextLang === 'en') {
            ensureObserver();
        }
    };

    window.getPortalLanguage = function () {
        return currentLang;
    };

    function initLanguageFromStorage() {
        let saved = 'id';
        try {
            saved = localStorage.getItem(STORAGE_KEY) === 'en' ? 'en' : 'id';
        } catch (e) {}
        if (saved === 'en') {
            window.setPortalLanguage('en');
        } else {
            updateToggleButtons('id');
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initLanguageFromStorage);
    } else {
        initLanguageFromStorage();
    }
})();
