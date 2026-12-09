<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Eksekutif Admin - Desa Madani BPS Kolaka Utara</title>
    
    <!-- Google Fonts: Plus Jakarta Sans, Cinzel & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons 1.11.3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        @font-face {
            font-family: 'Batangas';
            src: url('/fonts/batangas/Batangas-Bold.otf') format('opentype'),
                 url('/fonts/batangas/Batangas-Bold.ttf') format('truetype');
            font-weight: 700;
            font-style: normal;
            font-display: swap;
        }

        :root {
            --bs-font-sans-serif: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            --bs-body-font-family: var(--bs-font-sans-serif);
            --bs-body-bg: #f1f5f9;
            --madani-emerald: #059669;
            --madani-darkgreen: #047857;
            --madani-deep: #064e3b;
            --madani-navy: #0b2545;
            --madani-darknavy: #06182e;
            --madani-amber: #f59e0b;
        }

        body {
            font-family: var(--bs-font-sans-serif);
            background-color: #f1f5f9;
            color: #1e293b;
            min-height: 100vh;
        }

        .font-cinzel {
            font-family: 'Cinzel', serif !important;
            letter-spacing: 0.05em;
        }

        /* Fixed Left Sidebar with Rich Dark Executive Gradient */
        .admin-sidebar {
            width: 275px;
            background: radial-gradient(circle at 10% 10%, #06182e 0%, #0b2545 65%, #051a26 100%);
            color: #ffffff;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1045;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 4px 0 28px rgba(6, 24, 46, 0.3);
            border-right: 1px solid rgba(255, 255, 255, 0.07);
        }

        .admin-main-wrapper {
            background-color: #f1f5f9;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            .admin-sidebar.show {
                transform: translateX(0);
            }
            .admin-main-wrapper {
                margin-left: 0 !important;
            }
        }

        @media (min-width: 992px) {
            .admin-main-wrapper {
                margin-left: 275px;
            }
        }

        /* Sidebar Nav Links */
        .sidebar-nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.68rem 0.95rem;
            color: #94a3b8;
            font-size: 0.8125rem;
            font-weight: 600;
            border-radius: 0.85rem;
            text-decoration: none;
            transition: all 0.18s ease-in-out;
            margin-bottom: 0.35rem;
            border: 1px solid transparent;
            background: transparent;
            width: 100%;
            text-align: left;
            position: relative;
        }
        .sidebar-nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.08);
            transform: translateX(2px);
        }
        .sidebar-nav-link.active {
            color: #ffffff !important;
            background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;
            border-color: rgba(255, 255, 255, 0.18) !important;
            box-shadow: 0 4px 16px rgba(5, 150, 105, 0.4);
            font-weight: 700;
        }
        .sidebar-nav-link.active .badge {
            background-color: rgba(255, 255, 255, 0.25) !important;
            color: #ffffff !important;
        }

        /* Clean Card Bento */
        .bento-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04), 0 4px 14px rgba(15, 23, 42, 0.03);
            transition: all 0.2s ease;
        }
        .bento-card:hover {
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
        }

        .hero-banner {
            background: linear-gradient(135deg, var(--madani-deep) 0%, var(--madani-darkgreen) 50%, var(--madani-navy) 100%);
            color: #ffffff;
            border-radius: 1.15rem;
            position: relative;
            overflow: hidden;
        }

        .btn-emerald {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            border-color: #047857;
            color: #ffffff;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(5, 150, 105, 0.25);
            transition: all 0.18s ease-in-out;
        }
        .btn-emerald:hover, .btn-emerald:focus {
            background: linear-gradient(135deg, #047857 0%, #064e3b 100%);
            border-color: #064e3b;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.35);
        }

        .btn-outline-emerald {
            color: var(--madani-emerald);
            border-color: var(--madani-emerald);
            font-weight: 600;
            transition: all 0.18s ease-in-out;
        }
        .btn-outline-emerald:hover, .btn-outline-emerald:focus {
            background-color: var(--madani-emerald);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(5, 150, 105, 0.2);
        }

        /* Apple / Linear Segmented Mode Switcher */
        .mode-segmented-control {
            background: #f1f5f9;
            padding: 3px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            gap: 3px;
            border: 1px solid #e2e8f0;
        }
        .mode-seg-btn {
            background: transparent;
            border: none;
            color: #64748b;
            font-weight: 600;
            font-size: 12px;
            padding: 6px 14px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: all 0.18s ease-in-out;
            outline: none;
            text-decoration: none;
            user-select: none;
        }
        .mode-seg-btn:hover {
            color: #0f172a;
            background: rgba(255, 255, 255, 0.65);
        }
        .mode-seg-btn.active {
            background: #ffffff;
            color: #047857;
            font-weight: 700;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08), 0 2px 8px rgba(5, 150, 105, 0.08);
        }
        .mode-seg-btn.active i {
            color: #059669;
        }

        /* 12 Klaster PODES Grid (6x2 Header Grid) */
        .klaster-grid-container {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 10px;
            width: 100%;
            box-sizing: border-box;
        }
        @media (max-width: 1200px) {
            .klaster-grid-container {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 10px;
            }
        }
        @media (max-width: 768px) {
            .klaster-grid-container {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
            }
        }
        .klaster-card-item {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 8px 10px;
            height: 56px;
            min-width: 0;
            overflow: hidden;
            box-sizing: border-box;
            text-align: left;
            cursor: pointer;
            transition: all 0.15s ease-in-out;
            user-select: none;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .klaster-card-item:hover {
            border-color: #cbd5e1;
            background: #f8fafc;
            transform: translateY(-1px);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        }
        .klaster-card-item.active {
            border: 1.5px solid #10b981 !important;
            background: #f0fdf4 !important;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.15);
        }
        .klaster-card-item .klaster-title {
            font-size: 11.5px;
            font-weight: 700;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.25;
            margin-bottom: 2px;
        }
        .klaster-card-item.active .klaster-title {
            color: #065f46;
        }
        .klaster-card-item .klaster-status {
            font-size: 10.5px;
            color: #64748b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.2;
        }
        .klaster-card-item.active .klaster-status {
            color: #059669;
            font-weight: 600;
        }

        /* Sektoral Module List Items (Left 12 Klaster) */
        .podes-mod-item {
            border: 1px solid #e2e8f0;
            border-radius: 0.85rem;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            background: #ffffff;
            margin-bottom: 0.45rem;
            padding: 0.55rem 0.8rem;
            cursor: pointer;
            text-align: left;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .podes-mod-item:hover {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            transform: translateX(3px);
        }
        .podes-mod-item.active {
            border-color: #10b981;
            border-left: 4px solid #059669;
            background-color: #ecfdf5;
            box-shadow: 0 2px 10px rgba(5, 150, 105, 0.1);
        }
        .mod-icon-badge {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            background: #f1f5f9;
            color: #64748b;
            flex-shrink: 0;
            transition: all 0.18s;
        }
        .mod-icon-badge.active {
            background: #d1fae5;
            color: #059669;
        }
        .mod-name {
            font-size: 11.5px;
            color: #1e293b;
            font-weight: 600;
        }
        .mod-name.active {
            color: #065f46;
            font-weight: 800;
        }

        /* Sub-Table Horizontal Tabs */
        .subtable-pill {
            padding: 0.45rem 1rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.15s ease-in-out;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #475569;
            white-space: nowrap;
            flex-shrink: 0;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .subtable-pill:hover {
            background: #ffffff;
            border-color: #cbd5e1;
            color: #0f172a;
            transform: translateY(-1px);
        }
        .subtable-pill.active {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: #ffffff !important;
            border-color: #047857;
            font-weight: 700;
            box-shadow: 0 2px 10px rgba(5, 150, 105, 0.3);
        }

        /* Matrix Table Modern Styling */
        .matrix-table-container {
            border: 1px solid #e2e8f0;
            border-radius: 0.95rem;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }
        .matrix-row-normal {
            transition: background-color 0.12s ease;
        }
        .matrix-row-normal:hover {
            background-color: #f0fdf4 !important;
        }
        .matrix-row-active {
            background-color: #dcfce7 !important;
            color: #064e3b !important;
            border-left: 4px solid #059669 !important;
        }
        .matrix-row-active td {
            background-color: #dcfce7 !important;
            color: #064e3b !important;
            font-weight: 700;
        }
        .matrix-row-total {
            background-color: #f1f5f9 !important;
            color: #0f172a !important;
            font-weight: 800;
            border-top: 2px solid #cbd5e1 !important;
            border-bottom: 2px solid #cbd5e1 !important;
        }
        .matrix-row-total td {
            background-color: #f1f5f9 !important;
            color: #0f172a !important;
            font-weight: 800;
        }

        /* Variable Input Card */
        .variable-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.85rem;
            padding: 0.85rem 1rem;
            transition: all 0.15s ease;
        }
        .variable-card:focus-within {
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12);
        }

        .font-mono-num {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-variant-numeric: tabular-nums;
        }

        /* Context Chip Utility */
        .context-chip {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 9999px;
            padding: 0.35rem 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s ease-in-out;
        }
        .context-chip:hover {
            border-color: #cbd5e1;
            background: #ffffff;
        }

        /* No-scrollbar Utility */
        .no-scrollbar::-webkit-scrollbar {
            display: none !important;
        }
        .no-scrollbar {
            -ms-overflow-style: none !important;
            scrollbar-width: none !important;
        }

        /* Compatibility Utilities for Half-Step Spacing, Opacity & Flex Truncation */
        .gap-1\.5 { gap: 0.375rem !important; }
        .gap-2\.5 { gap: 0.625rem !important; }
        .g-1\.5 { --bs-gutter-x: 0.375rem; --bs-gutter-y: 0.375rem; }
        .p-3\.5 { padding: 1.125rem !important; }
        .px-2\.5 { padding-left: 0.625rem !important; padding-right: 0.625rem !important; }
        .px-3\.5 { padding-left: 0.9rem !important; padding-right: 0.9rem !important; }
        .py-0\.5 { padding-top: 0.15rem !important; padding-bottom: 0.15rem !important; }
        .py-1\.5 { padding-top: 0.4rem !important; padding-bottom: 0.4rem !important; }
        .py-2\.5 { padding-top: 0.625rem !important; padding-bottom: 0.625rem !important; }
        .mb-1\.5 { margin-bottom: 0.375rem !important; }
        .mb-2\.5 { margin-bottom: 0.625rem !important; }
        .min-w-0 { min-width: 0 !important; }
        .inset-0 { top: 0 !important; right: 0 !important; bottom: 0 !important; left: 0 !important; }
        .fw-black { font-weight: 800 !important; }
        .bg-opacity-20 { --bs-bg-opacity: 0.2 !important; }
        .bg-opacity-30 { --bs-bg-opacity: 0.3 !important; }
        .bg-opacity-95 { --bs-bg-opacity: 0.95 !important; }
        .border-opacity-10 { --bs-border-opacity: 0.1 !important; }
        .border-opacity-15 { --bs-border-opacity: 0.15 !important; }
        .border-opacity-25 { --bs-border-opacity: 0.25 !important; }
        .text-emerald-300 { color: #6ee7b7 !important; }
        .text-emerald-400 { color: #34d399 !important; }
        .shadow-2xs { box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05) !important; }

        /* Sleek Pill Search & Segmented View Switcher */
        .search-pill-box {
            height: 36px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 9999px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }
        .search-pill-box:focus-within {
            background-color: #ffffff;
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.12);
        }
        .kec-view-capsule {
            height: 36px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 9999px;
            padding: 3px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .kec-view-capsule .btn-view-tab {
            height: 28px;
            border-radius: 9999px;
            border: 0;
            padding: 0 12px;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            line-height: 1;
            box-shadow: none;
            transition: all 0.15s ease;
        }
        .kec-view-capsule .btn-view-tab.active {
            background-color: #059669;
            color: #ffffff;
            box-shadow: 0 1px 2px rgba(5, 150, 105, 0.25);
        }
        .kec-view-capsule .btn-view-tab:not(.active) {
            background-color: transparent;
            color: #64748b;
        }
        .kec-view-capsule .btn-view-tab:not(.active):hover {
            background-color: #e2e8f0;
            color: #0f172a;
        }
        .select-pill-box {
            height: 36px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 9999px;
            font-size: 12.5px;
            font-weight: 600;
            color: #334155;
            padding-top: 0;
            padding-bottom: 0;
            padding-left: 14px;
            padding-right: 32px;
            cursor: pointer;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }
        .select-pill-box:focus {
            background-color: #ffffff;
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.12);
            outline: none;
        }
        .desa-status-chip {
            height: 28px;
            border-radius: 9999px;
            border: 0;
            padding: 0 10px;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            line-height: 1;
            color: #64748b;
            background-color: transparent;
            box-shadow: none;
            transition: all 0.15s ease;
        }
        .desa-status-chip:hover {
            background-color: #e2e8f0;
            color: #0f172a;
        }
        .desa-status-chip.active {
            background-color: #059669;
            color: #ffffff;
            box-shadow: 0 1px 2px rgba(5, 150, 105, 0.25);
        }
        .desa-status-dot {
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            display: inline-block;
            flex-shrink: 0;
        }
        .desa-status-chip.active .desa-status-dot {
            background-color: #ffffff !important;
        }
        .table-modern thead th {
            position: sticky;
            top: 0;
            background-color: #f8fafc;
            color: #334155;
            border-bottom: 2px solid #e2e8f0;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding-top: 0.85rem;
            padding-bottom: 0.85rem;
            z-index: 2;
        }
        .table-modern tbody td {
            border-color: #f1f5f9;
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
            vertical-align: middle;
        }
        .table-modern tbody tr:hover {
            background-color: #f0fdf4 !important;
        }
        .overview-chart-wrap {
            position: relative;
            width: 100%;
        }
        .overview-doughnut-wrap {
            position: relative;
            width: 190px;
            height: 190px;
            margin: 0 auto;
        }
        .overview-shortcut-tile {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            text-align: left;
            transition: all 0.16s ease;
            width: 100%;
        }
        .overview-shortcut-tile:hover {
            background: #ffffff;
            border-color: #10b981;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.12);
            transform: translateY(-1px);
        }
        .overview-podes-card {
            background: linear-gradient(135deg, #064e3b 0%, #047857 55%, #0f172a 100%);
            border-radius: 14px;
            color: #ffffff;
        }

        /* Responsive Full-Height & Full-Width Excel Preview Modal */
        #modalUploadExcel .modal-upload-excel-dialog {
            width: 96vw;
            max-width: 1520px;
            height: 94vh;
            margin: 1.5vh auto;
        }
        #modalUploadExcel .modal-upload-excel-dialog.modal-fullscreen {
            width: 100vw;
            max-width: 100vw;
            height: 100vh;
            margin: 0;
        }
        #modalUploadExcel .modal-upload-excel-dialog.modal-fullscreen .modal-content {
            border-radius: 0 !important;
        }
        @media (max-width: 991.98px) {
            #modalUploadExcel .modal-upload-excel-dialog {
                width: 100vw;
                max-width: 100vw;
                height: 100vh;
                margin: 0;
            }
            #modalUploadExcel .modal-upload-excel-dialog .modal-content {
                border-radius: 0 !important;
            }
        }
        #modalUploadExcel .modal-content {
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        #modalUploadExcel #formUploadPodesExcel {
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
            min-height: 0;
            overflow: hidden;
        }
        #modalUploadExcel .modal-body {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
        }
        #modalUploadExcel .excel-pane-scroll {
            height: clamp(280px, 50vh, 640px);
            overflow: auto;
        }
        #modalUploadExcel .modal-fullscreen .excel-pane-scroll {
            height: clamp(340px, 60vh, 760px);
        }
        #modalUploadExcel #excelPreviewTableHead th {
            font-size: 11px;
            line-height: 1.25;
            padding: 0.4rem 0.5rem;
            vertical-align: top;
        }
        #modalUploadExcel #excelPreviewTableBody td {
            padding: 0.32rem 0.5rem;
            white-space: nowrap;
        }
        #modalUploadExcel .excel-sticky-col-row {
            position: sticky;
            left: 0;
            z-index: 2;
            background-color: #f8fafc;
        }
        #modalUploadExcel .excel-sticky-col-key {
            position: sticky;
            left: 44px;
            z-index: 2;
            background-color: #ffffff;
            box-shadow: 2px 0 4px rgba(15, 23, 42, 0.06);
        }
        #modalUploadExcel thead .excel-sticky-col-row,
        #modalUploadExcel thead .excel-sticky-col-key {
            z-index: 4;
            background-color: #f1f5f9;
        }
    </style>
</head>
<body>

    <!-- Mobile Backdrop -->
    <div id="sidebarBackdrop" onclick="toggleSidebar()" class="modal-backdrop fade d-lg-none" style="display: none; z-index: 1040;"></div>

    <!-- =========================================================================
         LEFT SIDEBAR: DESA MADANI BPS & PEMKAB KOLAKA UTARA (OFFICIAL MODERN)
         ========================================================================= -->
    <!-- SIDEBAR ADMIN PORTAL MODULAR DENGAN DROPDOWN ACCORDION -->
    @include('partials.admin-sidebar')

    <!-- =========================================================================
         RIGHT MAIN CONTENT WRAPPER
         ========================================================================= -->
    <div class="admin-main-wrapper flex-grow-1 d-flex flex-column min-vh-100">
        
        <!-- Top Navbar with Backdrop Blur & Clean Actions -->
        <header class="navbar navbar-expand bg-white bg-opacity-95 border-bottom sticky-top py-2.5 px-3 px-md-4 shadow-2xs" style="backdrop-filter: blur(12px); z-index: 1040; min-height: 56px;">
            <div class="container-fluid p-0 d-flex align-items-center justify-content-between">
                
                <!-- Left: Mobile Toggle & Breadcrumb -->
                <div class="d-flex align-items-center gap-2.5">
                    <button class="btn btn-sm btn-light border d-lg-none rounded-3 px-2 py-1 shadow-2xs" type="button" onclick="toggleSidebar()">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 small" style="font-size: 13.5px;">
                            <li class="breadcrumb-item text-secondary fw-semibold">Admin</li>
                            <li class="breadcrumb-item active fw-bold text-success" id="topbarActiveTabName" style="color: #059669 !important;">Ringkasan Eksekutif</li>
                        </ol>
                    </nav>
                </div>

                <!-- Right Actions: General Tabs -->
                <div class="d-flex align-items-center gap-2" id="navbarGeneralControls">
                    @if($admin->isOperatorDesa())
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1.5 d-flex align-items-center gap-1.5 font-mono" style="font-size: 12px;">
                            <i class="bi bi-house-door-fill"></i>
                            <span>Operator: Desa {{ $admin->desa }} (Kec. {{ $admin->kecamatan }})</span>
                        </span>
                    @endif
                </div>

            </div>
        </header>

        <!-- Main Body Container -->
        <main class="container-fluid px-3 px-md-4 py-4 flex-grow-1" style="background-color: #f1f5f9;">

            <!-- Flash Success Message -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-2xs d-flex align-items-center justify-content-between py-2.5 px-3 mb-3" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                        <span class="fw-semibold small">{{ session('success') }}</span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Flash Error Message -->
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-2xs d-flex align-items-center justify-content-between py-2.5 px-3 mb-3" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
                        <span class="fw-semibold small">{{ session('error') }}</span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- =================================================================
                 TAB 1: DASHBOARD MONITORING KELENGKAPAN DATA INPUT PODES
                 ================================================================= -->
            <div id="tabContentOverview">
                @php
                    $comp = $podesCompleteness ?? [
                        'total_modules' => 12,
                        'total_tables' => 0,
                        'filled_tables' => 0,
                        'complete_tables' => 0,
                        'total_cells' => 0,
                        'filled_cells' => 0,
                        'overall_pct' => 0.0,
                        'by_module' => [],
                        'incomplete_tables' => [],
                    ];
                @endphp

                <!-- Greeting & Overall Completeness Hero Banner -->
                <div class="hero-banner p-4 p-md-5 mb-4 shadow-2xs">
                    <div class="row align-items-center gy-3">
                        <div class="col-lg-7">
                            <span class="badge text-white mb-2 px-3 py-1 text-uppercase fw-bold" style="background: rgba(255, 255, 255, 0.18); border: 1px solid rgba(255, 255, 255, 0.25); font-size: 10px; letter-spacing: 0.5px;">
                                Monitoring Input Data PODES
                            </span>
                            <h2 class="fw-black mb-1.5">
                                Kelengkapan Data: <span style="color: #6ee7b7;">{{ number_format($comp['overall_pct'], 1, ',', '.') }}%</span>
                            </h2>
                            <p class="text-white-50 mb-3 small" style="max-width: 600px; line-height: 1.6;">
                                Pantau progres pengisian seluruh sel dan tabel survei PODES yang diinput melalui menu <strong>Input PODES</strong> pada {{ $comp['total_modules'] }} modul ({{ $comp['total_tables'] }} tabel).
                            </p>
                            <div class="w-100 rounded-pill overflow-hidden mb-2" style="max-width: 480px; height: 10px; background: rgba(255, 255, 255, 0.2);">
                                <div class="h-100 rounded-pill" style="width: {{ min(100, $comp['overall_pct']) }}%; background: linear-gradient(90deg, #34d399 0%, #6ee7b7 100%);"></div>
                            </div>
                            <div class="text-white-50 font-mono-num" style="font-size: 11.5px;">
                                <strong class="text-white">{{ number_format($comp['filled_cells'], 0, ',', '.') }}</strong> dari {{ number_format($comp['total_cells'], 0, ',', '.') }} total sel data sudah terisi
                            </div>
                        </div>
                        <div class="col-lg-5 text-lg-end">
                            <div class="d-inline-flex flex-wrap gap-2 justify-content-lg-end">
                                <div class="bg-white bg-opacity-10 rounded-3 px-3 py-2 text-center border border-white border-opacity-15">
                                    <div class="text-white-50" style="font-size: 10px;">Tahun Basis Data</div>
                                    <div class="fw-bold text-warning small" id="overviewTahunBasisData">{{ $podesPeriode ?? config('podes.periode_label', 'PODES 2024–2025') }}</div>
                                </div>
                                <button type="button" onclick="switchAdminTab('podes')" class="btn btn-light rounded-3 px-3.5 py-2 fw-bold text-success d-inline-flex align-items-center gap-2 shadow-xs" style="font-size: 12.5px;">
                                    <i class="bi bi-file-earmark-spreadsheet"></i>
                                    <span>Lanjut Input PODES</span>
                                    <i class="bi bi-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4 KPI Metric Cards: Kelengkapan Input PODES -->
                <div class="row g-3 mb-4">
                    <div class="col-sm-6 col-xl-3">
                        <div class="bento-card p-3.5 h-100">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Persentase Terisi</span>
                                <div class="rounded-3 bg-success bg-opacity-10 text-success p-2">
                                    <i class="bi bi-pie-chart-fill fs-5"></i>
                                </div>
                            </div>
                            <h3 class="fw-black mb-1 text-success font-mono-num">{{ number_format($comp['overall_pct'], 1, ',', '.') }}%</h3>
                            <small class="text-muted">Total kelengkapan seluruh modul PODES</small>
                        </div>
                    </div>

                    <div class="col-sm-6 col-xl-3">
                        <div class="bento-card p-3.5 h-100">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Sel Data Terisi</span>
                                <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-2">
                                    <i class="bi bi-check2-square fs-5"></i>
                                </div>
                            </div>
                            <h3 class="fw-black mb-1 font-mono-num">{{ number_format($comp['filled_cells'], 0, ',', '.') }}</h3>
                            <small class="text-muted">Dari <strong>{{ number_format($comp['total_cells'], 0, ',', '.') }}</strong> total sel tersedia</small>
                        </div>
                    </div>

                    <div class="col-sm-6 col-xl-3">
                        <div class="bento-card p-3.5 h-100">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Tabel Sudah Terisi</span>
                                <div class="rounded-3 bg-info bg-opacity-10 text-info p-2">
                                    <i class="bi bi-table fs-5"></i>
                                </div>
                            </div>
                            <h3 class="fw-black mb-1 text-info font-mono-num">{{ $comp['filled_tables'] }} <span class="fs-6 fw-semibold text-muted">/ {{ $comp['total_tables'] }}</span></h3>
                            <small class="text-muted">Tabel aktif di {{ $comp['total_modules'] }} modul PODES</small>
                        </div>
                    </div>

                    <div class="col-sm-6 col-xl-3">
                        <div class="bento-card p-3.5 h-100">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Tabel Lengkap (&ge; 90%)</span>
                                <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-2">
                                    <i class="bi bi-patch-check-fill fs-5"></i>
                                </div>
                            </div>
                            <h3 class="fw-black mb-1 text-warning font-mono-num">{{ $comp['complete_tables'] }} <span class="fs-6 fw-semibold text-muted">Tabel</span></h3>
                            <small class="text-muted">Siap verifikasi &amp; publikasi portal</small>
                        </div>
                    </div>
                </div>

                <!-- Progres Kelengkapan per Modul PODES + Daftar Tabel Belum Lengkap -->
                <div class="row g-3">
                    <!-- Kiri (7): Progres Kelengkapan 12 Modul PODES -->
                    <div class="col-xl-7">
                        <div class="bento-card p-3.5 p-md-4 h-100">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-3 mb-3 border-bottom">
                                <div>
                                    <h6 class="fw-bold mb-0.5 text-dark">Kelengkapan Data per Modul PODES</h6>
                                    <small class="text-muted">Persentase sel terisi pada masing-masing modul survei</small>
                                </div>
                                <button type="button" onclick="switchAdminTab('podes')" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold" style="font-size: 11.5px;">
                                    Buka Input PODES
                                </button>
                            </div>

                            <div class="space-y-3">
                                @foreach($comp['by_module'] as $mod)
                                    @php
                                        $barColor = $mod['pct'] >= 80 ? '#10b981' : ($mod['pct'] >= 40 ? '#f59e0b' : '#ef4444');
                                    @endphp
                                    <div class="p-2.5 rounded-3 bg-light border">
                                        <div class="d-flex align-items-center justify-content-between gap-2 mb-1.5">
                                            <div class="text-truncate">
                                                <span class="fw-bold text-dark" style="font-size: 12.5px;">{{ $mod['label'] }}</span>
                                                <span class="text-muted ms-1.5" style="font-size: 11px;">({{ $mod['table_count'] }} Tabel)</span>
                                            </div>
                                            <div class="d-flex align-items-center gap-2 flex-shrink-0 font-mono-num" style="font-size: 11.5px;">
                                                <span class="text-muted">{{ number_format($mod['filled_cells'], 0, ',', '.') }} / {{ number_format($mod['total_cells'], 0, ',', '.') }}</span>
                                                <span class="fw-black" style="color: {{ $barColor }};">{{ number_format($mod['pct'], 1, ',', '.') }}%</span>
                                            </div>
                                        </div>
                                        <div class="w-100 rounded-pill overflow-hidden" style="height: 7px; background-color: #e2e8f0;">
                                            <div class="h-100 rounded-pill" style="width: {{ min(100, $mod['pct']) }}%; background-color: {{ $barColor }};"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Kanan (5): Tabel dengan Kelengkapan Terendah / Belum 100% -->
                    <div class="col-xl-5">
                        <div class="bento-card p-3.5 p-md-4 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center justify-content-between gap-2 pb-3 mb-3 border-bottom">
                                    <div>
                                        <h6 class="fw-bold mb-0.5 text-dark">Tabel Perlu Dilengkapi</h6>
                                        <small class="text-muted">Prioritas tabel dengan pengisian di bawah 100%</small>
                                    </div>
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill font-mono-num" style="font-size: 11px;">
                                        {{ count($comp['incomplete_tables']) }} Tabel
                                    </span>
                                </div>

                                <div class="d-flex flex-column gap-2" style="max-height: 520px; overflow-y: auto;">
                                    @forelse($comp['incomplete_tables'] as $tbl)
                                        <div class="p-2.5 rounded-3 bg-light border d-flex align-items-center justify-content-between gap-2">
                                            <div class="overflow-hidden">
                                                <div class="fw-bold text-dark text-truncate" style="font-size: 12px;" title="{{ $tbl['title'] }}">
                                                    {{ $tbl['sheet'] }} &bull; {{ $tbl['title'] }}
                                                </div>
                                                <div class="text-muted text-truncate" style="font-size: 10.5px;">
                                                    {{ $tbl['module_label'] }} &bull; {{ number_format($tbl['filled_cells'], 0, ',', '.') }}/{{ number_format($tbl['total_cells'], 0, ',', '.') }} sel
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                                <span class="badge bg-white text-dark border font-mono-num" style="font-size: 11px;">{{ number_format($tbl['pct'], 1, ',', '.') }}%</span>
                                                <button type="button" onclick="switchAdminTab('podes')" class="btn btn-sm btn-outline-success rounded-pill px-2.5 py-0.5 fw-bold" style="font-size: 10.5px;">Input</button>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="p-4 text-center text-success fw-bold small bg-success-subtle rounded-3">
                                            <i class="bi bi-check-circle-fill fs-4 d-block mb-1"></i>
                                            Seluruh tabel PODES sudah 100% terisi!
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- =================================================================
                 TAB 2: WORKSPACE INPUT & VALIDASI PODES (DESA MADANI - 3 LANGKAH RAPI)
                 ================================================================= -->
            <div id="tabContentPodes" style="display: none;">

                <!-- LANGKAH 1: PILIH WILAYAH, PERIODE & AKSI DATA MADANI -->
                <div class="bento-card p-4 mb-3" id="podesControlsSection">
                    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 pb-3 mb-3 border-bottom">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-0.5 fw-bold" style="font-size: 10px;">LANGKAH 1</span>
                                <h6 class="fw-bold mb-0 text-dark">Pilih Wilayah &amp; Periode Data Madani</h6>
                            </div>
                            <small class="text-muted">Pilih kecamatan, desa, dan tahun basis data PODES sebelum mengisi atau mengubah tabel survei.</small>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <button type="button" onclick="openNewDesaModal()" class="btn btn-sm btn-emerald rounded-3 px-3 py-1.5 d-inline-flex align-items-center gap-1.5 shadow-2xs fw-bold text-nowrap" style="font-size: 12px;" title="Input Desa Baru">
                                <i class="bi bi-plus-lg"></i>
                                <span>Tambah Desa</span>
                            </button>
                        </div>
                    </div>

                    <div class="row g-3 align-items-end" id="navbarPodesControls">
                        @if($admin->isOperatorDesa())
                            <div class="col-12 col-md-8">
                                <label class="form-label text-muted fw-bold text-uppercase mb-1 d-block" style="font-size: 10.5px; letter-spacing: 0.04em;">Wilayah Tugas</label>
                                <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-primary-subtle text-primary border border-primary-subtle fw-bold" style="font-size: 12.5px;">
                                    <i class="bi bi-lock-fill"></i>
                                    <span class="text-truncate">Desa {{ $admin->desa }} (Kec. {{ $admin->kecamatan }})</span>
                                </div>
                                <select id="podesSelectKec" class="d-none"><option value="{{ strtoupper($admin->kecamatan) }}">{{ $admin->kecamatan }}</option></select>
                                <select id="podesSelectDesa" class="d-none"><option value="{{ strtoupper($admin->desa) }}">{{ $admin->desa }}</option></select>
                            </div>
                        @else
                            <div class="col-12 col-md-4">
                                <label for="podesSelectKec" class="form-label text-muted fw-bold text-uppercase mb-1 d-block" style="font-size: 10.5px; letter-spacing: 0.04em;">Kecamatan</label>
                                <select id="podesSelectKec" onchange="onPodesKecChange()" class="form-select form-select-sm rounded-3 border-secondary-subtle fw-bold text-dark py-2 px-3 shadow-2xs w-100" style="font-size: 12.5px; cursor: pointer; background-color: #ffffff;">
                                    @foreach($kecamatanList as $k)
                                        <option value="{{ strtoupper($k['nama']) }}" {{ strtoupper($k['nama']) == 'LASUSUA' ? 'selected' : '' }}>
                                            {{ $k['nama'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="podesSelectDesa" class="form-label text-muted fw-bold text-uppercase mb-1 d-block" style="font-size: 10.5px; letter-spacing: 0.04em;">Desa / Kelurahan</label>
                                <div class="d-flex align-items-center gap-1.5">
                                    <select id="podesSelectDesa" onchange="onPodesDesaChange()" class="form-select form-select-sm rounded-3 border-secondary-subtle fw-bold text-dark py-2 px-3 shadow-2xs flex-grow-1" style="font-size: 12.5px; cursor: pointer; background-color: #ffffff;">
                                        <!-- Populated via JS -->
                                    </select>
                                    <button type="button" onclick="navigatePodesDesa(-1)" class="btn btn-sm btn-light border rounded-3 px-2.5 py-2 text-secondary hover:text-dark shadow-2xs flex-shrink-0" title="Desa Sebelumnya" style="line-height: 1.1;">
                                        <i class="bi bi-chevron-left" style="font-size: 11px;"></i>
                                    </button>
                                    <button type="button" onclick="navigatePodesDesa(1)" class="btn btn-sm btn-light border rounded-3 px-2.5 py-2 text-secondary hover:text-dark shadow-2xs flex-shrink-0" title="Desa Berikutnya" style="line-height: 1.1;">
                                        <i class="bi bi-chevron-right" style="font-size: 11px;"></i>
                                    </button>
                                </div>
                            </div>
                        @endif

                        <div class="col-12 col-md-4">
                            <label for="podesSelectPeriode" class="form-label text-muted fw-bold text-uppercase mb-1 d-block" style="font-size: 10.5px; letter-spacing: 0.04em;">Tahun / Periode PODES</label>
                            <select id="podesSelectPeriode" onchange="onPodesPeriodChange(this)" aria-label="Pilih Tahun Periode PODES" title="Pilih Tahun / Periode PODES" class="form-select form-select-sm rounded-3 fw-bold font-mono shadow-2xs py-2 px-3 w-100" style="background-color: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; font-size: 12.5px; cursor: pointer;">
                                @foreach(($availablePodesPeriods ?? ['PODES 2024-2025', 'PODES 2025-2026', 'PODES 2026', 'PODES 2026-2027']) as $periodOpt)
                                    <option value="{{ $periodOpt }}" {{ ($podesPeriode ?? 'PODES 2024-2025') === $periodOpt ? 'selected' : '' }}>
                                        {{ $periodOpt }}
                                    </option>
                                @endforeach
                                <option value="__CUSTOM__">+ Tahun Lain...</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- EDITOR DATA NON-PODES (DUSUN & LUAS WILAYAH) -->
                <div class="bento-card p-4 mb-3">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 pb-3 mb-3 border-bottom">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-0.5">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2.5 py-0.5 fw-bold" style="font-size: 10px;">DATA WILAYAH NON-PODES</span>
                                <h6 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;">Ubah Jumlah Dusun &amp; Luas Wilayah</h6>
                            </div>
                            <small class="text-muted">Jumlah Keluarga, Penduduk, dan Kepadatan otomatis mengikuti inputan tabel PODES di bawah.</small>
                        </div>
                        <button type="button" onclick="savePodesSummaryFields()" id="btnSavePodesSummary" class="btn btn-sm btn-emerald rounded-pill px-3.5 py-1.5 fw-bold shadow-2xs flex-shrink-0" style="font-size: 12px;">
                            <i class="bi bi-check2-circle me-1"></i>Simpan Dusun &amp; Luas
                        </button>
                    </div>
                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <label for="sumInputDusun" class="form-label text-muted fw-bold text-uppercase mb-1 d-block" style="font-size: 10.5px;">Jumlah Dusun</label>
                            <input type="number" min="0" id="sumInputDusun" class="form-control form-control-sm rounded-3 fw-bold font-mono-num py-2 px-3" value="0">
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="sumInputLuas" class="form-label text-muted fw-bold text-uppercase mb-1 d-block" style="font-size: 10.5px;">Luas Wilayah (km²)</label>
                            <input type="number" min="0" step="0.01" id="sumInputLuas" class="form-control form-control-sm rounded-3 fw-bold font-mono-num py-2 px-3" value="0">
                        </div>
                    </div>
                </div>

                <!-- LANGKAH 2: PILIH KLASTER PODES (6x2 Grid) -->
                <div class="bento-card p-4 mb-3">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-0.5 fw-bold" style="font-size: 10px;">LANGKAH 2</span>
                            <span class="fw-bold text-dark" style="font-size: 13.5px;">
                                Pilih Klaster PODES <span class="text-muted fw-normal small">&middot; 12 Modul</span>
                            </span>
                        </div>
                        <span class="badge bg-light text-secondary border rounded-pill px-3 py-1 fw-semibold" style="font-size: 11px;" id="klasterFilledStatusSummary">
                            Terisi 4 dari 12 klaster
                        </span>
                    </div>

                    <div class="klaster-grid-container" id="klasterGridContainer">
                        <!-- Populated dynamically via JS -->
                    </div>
                </div>

                <!-- LANGKAH 3: PILIH SUB-TABEL & FORMULIR INPUT DATA -->
                <div class="bento-card p-4">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-3 pb-3 border-bottom">
                        <div class="d-flex align-items-center gap-2.5 overflow-hidden">
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-0.5 fw-bold flex-shrink-0" style="font-size: 10px;">LANGKAH 3</span>
                            <span class="badge text-white px-2.5 py-1 fw-bold font-mono-num rounded-2 shadow-2xs flex-shrink-0" style="background: #059669; font-size: 11px;" id="currentTableBadge">Tabel 1.1</span>
                            <span class="text-dark fw-bold text-truncate" style="font-size: 16px;" id="currentModuleBreadcrumb">Keterangan Umum Desa</span>
                        </div>
                    </div>

                    <!-- Sub-Table Dropdown Selector -->
                    <div class="p-3 rounded-3 bg-light border mb-3.5" id="subTableDropdownSection">
                        <label class="form-label text-muted fw-bold text-uppercase mb-1.5 d-block" style="font-size: 10.5px; letter-spacing: 0.04em;" id="subTableDropdownLabel">
                            Pilih Sub-Tabel (1 dari 5)
                        </label>
                        <select id="subTableSelectDropdown" onchange="onSubTableDropdownChange(this.value)" class="form-select rounded-3 border-secondary-subtle fw-semibold text-dark py-2 px-3 shadow-2xs" style="font-size: 13px; cursor: pointer; background-color: #ffffff;">
                            <!-- Populated via JS -->
                        </select>
                    </div>

                    <!-- Active Sub-Table Title -->
                    <h6 class="fw-bold text-dark mb-3 lh-base" style="font-size: 14px;" id="currentTableTitle">
                        Status Pemerintahan di Kabupaten Kolaka Utara, 2025
                    </h6>

                    <!-- PANEL FORMULIR DESA (FOCUS MODE) -->
                    <div id="panelWorkForm">
                                <div id="formLoadingSpinner" class="text-center py-5 text-muted" style="display: none;">
                                    <div class="spinner-border spinner-border-sm text-success mb-2" role="status"></div>
                                    <div class="small fw-semibold">Memuat variabel desa...</div>
                                </div>

                                <form id="podesDynamicForm" onsubmit="submitPodesForm(event)">
                                    <div class="list-group list-group-flush border rounded-3 overflow-hidden mb-4" id="formInputsContainer">
                                        <!-- Dynamic Inputs Rendered via JS as List -->
                                    </div>

                                    <div class="pt-4 border-top d-flex flex-wrap align-items-center justify-content-between gap-2 mt-4">
                                        <div class="d-flex align-items-center gap-2 text-secondary small" style="font-size: 11.5px;" id="formSaveStatusIndicator">
                                            <span class="rounded-circle bg-warning d-inline-block" style="width: 8px; height: 8px;"></span>
                                            <span id="formSaveStatusText">Belum disimpan · tersimpan terakhir 13:21</span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <button type="button" onclick="navigatePodesSubtable(-1)" class="btn btn-sm btn-light border rounded-pill px-3 py-1.5 fw-semibold shadow-2xs" style="font-size: 12px;">
                                                <i class="bi bi-chevron-left me-1"></i>Sebelumnya
                                            </button>
                                            <button type="submit" class="btn btn-sm btn-emerald rounded-pill px-4 py-1.5 fw-bold shadow-2xs" style="font-size: 12px;">
                                                Simpan Perubahan
                                            </button>
                                            <button type="button" onclick="navigatePodesSubtable(1)" class="btn btn-sm btn-light border rounded-pill px-3 py-1.5 fw-semibold shadow-2xs" style="font-size: 12px;">
                                                Berikutnya<i class="bi bi-chevron-right ms-1"></i>
                                            </button>
                                        </div>
                                    </div>
                    </form>
                </div>

            </div>

        </div>

        <!-- =================================================================
                 TAB 3: MASTER DATA DESA (133 DESA)
                 ================================================================= -->
            @php
                $desaMandiriCount = collect($flatDesaList)->where('status', 'Mandiri')->count();
                $desaMajuCount = collect($flatDesaList)->where('status', 'Maju')->count();
                $desaBerkembangCount = collect($flatDesaList)->where('status', 'Berkembang')->count();
            @endphp
            <div id="tabContentDesa" style="display: none;">
                <!-- Header & Filter Card (Modern, Rapi & Elegan) -->
                <div class="bento-card p-3 p-md-4 mb-3">
                    <!-- Baris 1: Judul, Badge Jumlah & Tombol Aksi Utama -->
                    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 pb-3 mb-3 border-bottom">
                        <div class="min-w-0">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <h5 class="fw-bold mb-0 text-dark">Master Data Potensi Desa</h5>
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 11px;">
                                    <span id="masterDesaCountBadge">{{ count($flatDesaList) }}</span> Desa &amp; Kelurahan
                                </span>
                                <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 11px;">
                                    {{ count($kecamatanList) }} Kecamatan
                                </span>
                            </div>
                            <small class="text-muted d-block" id="desaTableCountText">
                                Menampilkan seluruh <strong>{{ count($flatDesaList) }}</strong> Desa dan Kelurahan di <span id="masterKecCountSubtitle">{{ count($kecamatanList) }}</span> Kecamatan
                            </small>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                            @if(!$admin->isOperatorDesa())
                                <button type="button" onclick="switchAdminTab('kecamatan')" class="btn btn-sm btn-light border rounded-pill px-3 d-inline-flex align-items-center gap-1.5 text-secondary fw-semibold text-nowrap shadow-2xs" style="height: 38px; font-size: 12px;">
                                    <i class="bi bi-map-fill text-success"></i>
                                    <span>Master Kecamatan (<span id="subTabKecCount">{{ count($kecamatanList) }}</span>)</span>
                                </button>
                                <button type="button" onclick="openNewDesaModal()" class="btn btn-sm btn-emerald rounded-pill px-3.5 d-inline-flex align-items-center gap-1.5 fw-bold text-nowrap shadow-2xs" style="height: 38px; font-size: 12.5px;">
                                    <i class="bi bi-plus-circle-fill"></i>
                                    <span>Input Desa Baru</span>
                                </button>
                            @endif
                        </div>
                    </div>

                    <!-- Baris 2: Pencarian, Filter Kecamatan, Quick Status Filter & View Switcher -->
                    <div class="d-flex flex-column flex-xl-row align-items-stretch align-items-xl-center justify-content-between gap-3">
                        <div class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
                            <!-- Search Pill -->
                            <div class="search-pill-box d-flex align-items-center px-3 gap-2 flex-grow-1" style="min-width: 220px; max-width: 300px; height: 38px;">
                                <i class="bi bi-search text-muted flex-shrink-0" style="font-size: 13px;"></i>
                                <input type="text" id="inputSearchDesa" onkeyup="filterDesaTable()" placeholder="Cari desa, kecamatan, komoditas..." class="form-control form-control-sm border-0 bg-transparent shadow-none p-0 text-dark" style="font-size: 12.5px;">
                            </div>

                            <!-- Select Kecamatan Pill -->
                            <select id="selectFilterKecamatan" onchange="filterDesaTable()" class="form-select form-select-sm select-pill-box" style="width: auto; min-width: 180px; max-width: 220px; height: 38px;">
                                <option value="">Semua Kecamatan ({{ count($kecamatanList) }})</option>
                                @foreach($kecamatanList as $k)
                                    <option value="{{ $k['nama'] }}">{{ $k['nama'] }}</option>
                                @endforeach
                            </select>

                            <!-- Filter Status Hidden (Default: Semua) -->
                            <select id="selectFilterStatus" onchange="filterDesaTable()" class="d-none" aria-hidden="true">
                                <option value="">Semua Status</option>
                            </select>
                        </div>

                        <div class="d-flex align-items-center justify-content-between justify-content-xl-end gap-2 flex-shrink-0">
                            <span class="text-muted small fw-semibold d-none d-xxl-inline" style="font-size: 11.5px;">Tampilan:</span>
                            <div class="kec-view-capsule" role="group" aria-label="Mode Tampilan Desa" style="height: 38px;">
                                <button type="button" id="btnDesaViewTable" onclick="setDesaViewMode('table')" class="btn btn-view-tab active">
                                    <i class="bi bi-table"></i>
                                    <span>Tabel</span>
                                </button>
                                <button type="button" id="btnDesaViewCards" onclick="setDesaViewMode('cards')" class="btn btn-view-tab">
                                    <i class="bi bi-grid-fill"></i>
                                    <span>Kartu</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- MODE 1: TABEL MODERN (DEFAULT) -->
                <div id="desaTableContainer" class="bento-card overflow-hidden shadow-sm">
                    <div class="table-responsive" style="max-height: 720px;">
                        <table class="table table-hover table-modern table-modern-sticky align-middle mb-0" id="tableDesaMaster">
                            <thead>
                                <tr>
                                    <th class="px-3 text-center" style="width: 48px;">#</th>
                                    <th style="min-width: 180px;">DESA / KELURAHAN</th>
                                    <th style="min-width: 140px;">KECAMATAN</th>
                                    <th class="text-center" style="min-width: 110px;">SKOR IPD</th>
                                    <th class="text-center" style="min-width: 125px;">STATUS</th>
                                    <th style="min-width: 250px;">KOMODITAS UTAMA</th>
                                    <th style="min-width: 180px;">FASILITAS KES.</th>
                                    <th class="text-center px-3" style="width: 105px;">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($flatDesaList as $idx => $d)
                                    @php
                                        $ipdNum = (float) ($d['ipd'] ?? 70);
                                        $isKel = str_contains(strtolower($d['nama_desa']), 'kelurahan') || strtolower($d['nama_desa']) === 'lasusua';
                                    @endphp
                                    <tr class="desa-row"
                                        data-nama="{{ strtolower($d['nama_desa']) }}"
                                        data-kecamatan="{{ $d['nama_kec'] }}"
                                        data-status="{{ $d['status'] }}"
                                        data-komoditas="{{ strtolower($d['komoditas']) }}">
                                        <td class="px-3 text-center text-muted fw-bold" style="font-size: 12px;">{{ $idx + 1 }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="fw-bold text-dark" style="font-size: 13.5px;">{{ $d['nama_desa'] }}</span>
                                                @if($isKel)
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill" style="font-size: 9.5px; padding: 2px 7px;">Kelurahan</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-secondary fw-medium" style="font-size: 13px;">{{ $d['nama_kec'] }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="fw-bold text-success" style="font-size: 13.5px; font-variant-numeric: tabular-nums;">
                                                {{ number_format($ipdNum, 1) }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            @if($d['status'] === 'Mandiri')
                                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-bold d-inline-flex align-items-center gap-1" style="font-size: 11px;">
                                                    <i class="bi bi-circle-fill text-success" style="font-size: 6px;"></i>
                                                    <span>Mandiri</span>
                                                </span>
                                            @elseif($d['status'] === 'Maju')
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2.5 py-1 fw-bold d-inline-flex align-items-center gap-1" style="font-size: 11px;">
                                                    <i class="bi bi-circle-fill text-warning" style="font-size: 6px;"></i>
                                                    <span>Maju</span>
                                                </span>
                                            @else
                                                <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-2.5 py-1 fw-bold d-inline-flex align-items-center gap-1" style="font-size: 11px;">
                                                    <i class="bi bi-circle-fill text-info" style="font-size: 6px;"></i>
                                                    <span>Berkembang</span>
                                                </span>
                                            @endif
                                        </td>
                                        <td style="max-width: 260px;">
                                            <span class="text-dark fw-medium" style="font-size: 12.5px; line-height: 1.45;">
                                                {{ $d['komoditas'] ?: '-' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-secondary" style="font-size: 12px;">
                                                {{ $d['faskes'] ?: 'Poskesdes / Pustu' }}
                                            </span>
                                        </td>
                                        <td class="text-center px-3">
                                            <button type="button" onclick="editDesaData('{{ addslashes($d['nama_desa']) }}', '{{ addslashes($d['nama_kec']) }}', '{{ $d['ipd'] }}', '{{ $d['status'] }}', '{{ addslashes($d['komoditas']) }}', '{{ addslashes($d['faskes']) }}', '{{ $d['lat'] }}', '{{ $d['lng'] }}')" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1 fw-bold d-inline-flex align-items-center gap-1 shadow-2xs" style="font-size: 11.5px;" title="Edit Profil Desa">
                                                <i class="bi bi-pencil-square"></i>
                                                <span>Edit</span>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Footer Summary Bar -->
                    <div class="p-3 bg-light border-top d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2" style="font-size: 12px;">
                        <div class="text-muted" id="desaFooterSummary">
                            Menampilkan <strong>{{ count($flatDesaList) }}</strong> Desa &amp; Kelurahan di Kabupaten Kolaka Utara
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1">{{ $desaMandiriCount }} Mandiri</span>
                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2.5 py-1">{{ $desaMajuCount }} Maju</span>
                            <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-2.5 py-1">{{ $desaBerkembangCount }} Berkembang</span>
                        </div>
                    </div>
                </div>

                <!-- MODE 2: GRID KARTU DESA -->
                <div id="desaGridContainer" class="row g-3" style="display: none;">
                    @foreach($flatDesaList as $idx => $d)
                        @php
                            $desaBadgeClass = $d['status'] === 'Mandiri'
                                ? 'bg-success-subtle text-success border-success-subtle'
                                : ($d['status'] === 'Maju' ? 'bg-warning-subtle text-warning border-warning-subtle' : 'bg-info-subtle text-info border-info-subtle');
                            $desaBarColor = $d['status'] === 'Mandiri'
                                ? '#10b981'
                                : ($d['status'] === 'Maju' ? '#f59e0b' : '#0ea5e9');
                            $desaBarWidth = min(100, max(5, (float) $d['ipd']));
                        @endphp
                        <div class="col-12 col-sm-6 col-xl-4 col-xxl-3 desa-card-col"
                             data-nama="{{ strtolower($d['nama_desa']) }}"
                             data-kecamatan="{{ $d['nama_kec'] }}"
                             data-status="{{ $d['status'] }}"
                             data-komoditas="{{ strtolower($d['komoditas']) }}">
                            <div class="bento-card p-3 h-100 d-flex flex-column justify-content-between gap-2.5 bg-white">
                                <div>
                                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2.5">
                                        <div class="min-w-0">
                                            <div class="d-flex align-items-center gap-1.5 mb-0.5">
                                                <span class="badge bg-light text-secondary border rounded-pill font-mono-num" style="font-size: 10px;">#{{ $idx + 1 }}</span>
                                                <span class="text-muted text-truncate" style="font-size: 11px;">Kec. {{ $d['nama_kec'] }}</span>
                                            </div>
                                            <h6 class="fw-bold text-dark mb-0 text-truncate">{{ $d['nama_desa'] }}</h6>
                                        </div>
                                        <span class="badge {{ $desaBadgeClass }} border rounded-pill px-2.5 py-1 fw-semibold flex-shrink-0" style="font-size: 10.5px;">{{ $d['status'] }}</span>
                                    </div>

                                    <div class="bg-light border rounded-3 p-2.5 mb-2.5">
                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                            <span class="text-muted text-uppercase fw-bold" style="font-size: 9.5px; letter-spacing: 0.4px;">Skor IPD</span>
                                            <span class="fw-bold font-mono-num text-success" style="font-size: 13px;">{{ number_format($d['ipd'], 1) }}</span>
                                        </div>
                                        <div class="w-100 rounded-pill overflow-hidden" style="height: 5px; background-color: #e2e8f0;">
                                            <div class="h-100 rounded-pill desa-ipd-bar" style="width: {{ $desaBarWidth }}%; background-color: {{ $desaBarColor }};"></div>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center gap-1.5 mb-1">
                                        <i class="bi bi-flower2 text-success flex-shrink-0" style="font-size: 12px;"></i>
                                        <span class="fw-semibold text-dark text-truncate desa-card-komoditas" style="font-size: 11.5px;">{{ $d['komoditas'] }}</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-1.5 text-muted">
                                        <i class="bi bi-hospital flex-shrink-0" style="font-size: 11.5px;"></i>
                                        <span class="text-truncate desa-card-faskes" style="font-size: 11px;">{{ $d['faskes'] }}</span>
                                    </div>
                                </div>

                                <button type="button" onclick="editDesaData('{{ addslashes($d['nama_desa']) }}', '{{ addslashes($d['nama_kec']) }}', '{{ $d['ipd'] }}', '{{ $d['status'] }}', '{{ addslashes($d['komoditas']) }}', '{{ addslashes($d['faskes']) }}', '{{ $d['lat'] }}', '{{ $d['lng'] }}')" class="btn btn-sm btn-outline-success w-100 rounded-pill fw-bold py-1.5 d-flex align-items-center justify-content-center gap-1.5" style="font-size: 11.5px;">
                                    <i class="bi bi-pencil-square"></i>
                                    <span>Edit Profil Desa</span>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- =================================================================
                 TAB 3B: MASTER KECAMATAN (OPSI A: GRID KARTU VISUAL + EDITOR 2 KOLOM)
                 ================================================================= -->
            <div id="tabContentKecamatan" style="display: none;">
                <!-- VIEW 1: DIREKTORI KARTU & TABEL KECAMATAN -->
                <div id="kecDirectoryView">
                    <div class="bento-card p-3 p-md-4 mb-3">
                        <!-- Baris 1: Judul, Badge Wilayah & Tombol Aksi Utama -->
                        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 pb-3 mb-3 border-bottom">
                            <div class="min-w-0">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <h5 class="fw-bold mb-0 text-dark">Master Kecamatan &amp; Konten Portal Agregat</h5>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 font-mono-num" style="font-size: 11px;">
                                        <span id="kecHeaderCount">{{ count($kecamatanList) }}</span> Wilayah
                                    </span>
                                </div>
                                <small class="text-muted d-block" id="kecTableCountText">Menampilkan seluruh <strong>{{ count($kecamatanList) }}</strong> Kecamatan beserta foto kartu, populasi, komoditas, dan metrik <code>/portal/agregat</code></small>
                            </div>

                            <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                                @if(!$admin->isOperatorDesa())
                                    <button type="button" onclick="switchAdminTab('aggregate')" class="btn btn-sm btn-outline-success rounded-pill px-3 d-inline-flex align-items-center gap-1.5 fw-bold text-nowrap" style="height: 36px; font-size: 12px;">
                                        <i class="bi bi-sliders2-vertical"></i>
                                        <span>Edit Ringkasan Kab.</span>
                                    </button>
                                @endif
                                <a href="/portal/agregat" target="_blank" class="btn btn-sm btn-light border rounded-pill px-3 d-inline-flex align-items-center gap-1.5 text-secondary fw-semibold text-nowrap" style="height: 36px; font-size: 12px;">
                                    <i class="bi bi-box-arrow-up-right text-success"></i>
                                    <span>Lihat Portal</span>
                                </a>

                                @if(!$admin->isOperatorDesa())
                                    <button type="button" onclick="openNewKecamatanModal()" class="btn btn-sm btn-emerald rounded-pill px-3.5 d-inline-flex align-items-center gap-1.5 fw-bold text-nowrap" style="height: 36px; font-size: 12px;">
                                        <i class="bi bi-plus-circle-fill"></i>
                                        <span>Tambah Kecamatan</span>
                                    </button>
                                @endif
                            </div>
                        </div>

                        <!-- Baris 2: Pencarian Pill & Switcher Mode Tampilan -->
                        <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center justify-content-between gap-2.5">
                            <div class="search-pill-box d-flex align-items-center px-3 gap-2" style="width: 100%; max-width: 320px;">
                                <i class="bi bi-search text-muted flex-shrink-0" style="font-size: 13px;"></i>
                                <input type="text" id="inputSearchKecamatan" onkeyup="filterKecamatanTable()" placeholder="Cari kecamatan atau komoditas..." class="form-control form-control-sm border-0 bg-transparent shadow-none p-0 text-dark" style="font-size: 12.5px;">
                            </div>

                            <div class="d-flex align-items-center justify-content-between justify-content-sm-end gap-2 flex-shrink-0">
                                <span class="text-muted small fw-semibold d-none d-md-inline" style="font-size: 11.5px;">Tampilan:</span>
                                <div class="kec-view-capsule" role="group" aria-label="Mode Tampilan Kecamatan">
                                    <button type="button" id="btnKecViewCards" onclick="setKecamatanViewMode('cards')" class="btn btn-view-tab active">
                                        <i class="bi bi-grid-fill"></i>
                                        <span>Kartu</span>
                                    </button>
                                    <button type="button" id="btnKecViewTable" onclick="setKecamatanViewMode('table')" class="btn btn-view-tab">
                                        <i class="bi bi-table"></i>
                                        <span>Tabel</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- GRID KARTU VISUAL (DEFAULT) -->
                    <div id="kecGridContainer" class="row g-3">
                        @foreach($kecamatanList as $idx => $k)
                            @php
                                $kecDesaCount = $k['desa_count'] ?? count($k['desaList'] ?? $k['desa_list'] ?? []);
                                $kecStatus = $k['status_ipd'] ?? 'Maju';
                                $kecFoto = $k['foto'] ?? '/images/jadesta/kebun_kakao_totallang.jpg';
                                $kecPopTotal = (int) ($k['penduduk_total'] ?? 0);
                                $statusBadge = $kecStatus === 'Mandiri'
                                    ? 'bg-success text-white'
                                    : ($kecStatus === 'Maju' ? 'bg-warning text-dark' : 'bg-info text-dark');
                            @endphp
                            <div class="col-12 col-sm-6 col-xl-4 col-xxl-3 kec-card-col"
                                 data-index="{{ $idx + 1 }}"
                                 data-nama="{{ strtolower($k['nama'] ?? '') }}"
                                 data-kode="{{ strtolower($k['kode'] ?? '') }}"
                                 data-komoditas="{{ strtolower(($k['komoditas_dominan'] ?? '') . ' ' . ($k['komoditas'] ?? '') . ' ' . ($k['produk_unggulan'] ?? '')) }}"
                                 data-kec-json='@json($k)'>
                                <div class="bento-card overflow-hidden h-100 d-flex flex-column">
                                    <!-- Card Photo Header -->
                                    <div class="position-relative" style="height: 158px; background: #0f172a;">
                                        <img src="{{ $kecFoto }}"
                                             alt="Foto {{ $k['nama'] ?? '' }}"
                                             class="w-100 h-100 object-fit-cover"
                                             onerror="this.src='/images/jadesta/kebun_kakao_totallang.jpg'">
                                        <div class="position-absolute inset-0 w-100 h-100 top-0 start-0" style="background: linear-gradient(to top, rgba(15, 23, 42, 0.90) 0%, rgba(15, 23, 42, 0.20) 55%, rgba(15, 23, 42, 0.40) 100%);"></div>

                                        <!-- Top Badges -->
                                        <div class="position-absolute top-0 start-0 end-0 p-2.5 d-flex align-items-center justify-content-between">
                                            <span class="badge bg-dark bg-opacity-75 text-white border border-white border-opacity-25 rounded-pill font-mono-num" style="font-size: 10px;">
                                                {{ $k['kode'] ?? '-' }}
                                            </span>
                                            <span class="badge {{ $statusBadge }} rounded-pill fw-bold" style="font-size: 10px;">
                                                {{ $kecStatus }}
                                            </span>
                                        </div>

                                        <!-- Bottom Title Over Image -->
                                        <div class="position-absolute bottom-0 start-0 end-0 p-3">
                                            <div class="d-flex align-items-end justify-content-between gap-2">
                                                <div class="min-w-0">
                                                    <h6 class="fw-bold text-white mb-0 text-truncate">{{ $k['nama'] ?? '-' }}</h6>
                                                    <div class="text-white-50 text-truncate" style="font-size: 11px;">{{ $k['tag'] ?? '-' }}</div>
                                                </div>
                                                <span class="badge text-white font-mono-num flex-shrink-0" style="background: rgba(15, 23, 42, 0.68); border: 1px solid rgba(255, 255, 255, 0.28); font-size: 10px;">
                                                    IPD {{ number_format((float) ($k['ipd'] ?? 70), 1) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Card Body -->
                                    <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between gap-2.5 bg-white">
                                        <div>
                                            <div class="row g-1.5 text-center bg-light rounded-3 p-2 mb-2.5 border">
                                                <div class="col-4 border-end">
                                                    <div class="text-muted text-uppercase" style="font-size: 9px; letter-spacing: 0.4px;">Penduduk</div>
                                                    <div class="fw-bold text-dark font-mono-num" style="font-size: 12px;">{{ number_format($kecPopTotal, 0, ',', '.') }} <span class="fw-normal text-muted" style="font-size: 10px;">Jiwa</span></div>
                                                </div>
                                                <div class="col-4 border-end">
                                                    <div class="text-muted text-uppercase" style="font-size: 9px; letter-spacing: 0.4px;">Desa</div>
                                                    <div class="fw-bold text-dark font-mono-num" style="font-size: 12px;">{{ $kecDesaCount }}</div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="text-muted text-uppercase" style="font-size: 9px; letter-spacing: 0.4px;">IMK</div>
                                                    <div class="fw-bold text-success font-mono-num" style="font-size: 12px;">{{ number_format((int) ($k['imk'] ?? 0), 0, ',', '.') }}</div>
                                                </div>
                                            </div>

                                            <div class="d-flex align-items-center gap-1.5 mb-1">
                                                <i class="bi bi-flower2 text-success flex-shrink-0" style="font-size: 12px;"></i>
                                                <span class="fw-semibold text-dark text-truncate" style="font-size: 11.5px;">{{ $k['komoditas_dominan'] ?? ($k['komoditas'] ?? '-') }}</span>
                                            </div>
                                            <div class="text-muted font-mono-num text-truncate" style="font-size: 10.5px;">
                                                BUMDes {{ (int) ($k['bumdes'] ?? 0) }} &bull; Sekolah {{ (int) ($k['total_sekolah'] ?? 0) }} &bull; PLN {{ number_format((int) ($k['pln_kk'] ?? 0), 0, ',', '.') }} KK
                                            </div>
                                        </div>

                                        @if(!$admin->isOperatorDesa())
                                            <button type="button" onclick="editKecamatanFromRow(this)" class="btn btn-sm btn-outline-success w-100 rounded-pill fw-bold py-1.5 d-flex align-items-center justify-content-center gap-1.5" style="font-size: 11.5px;">
                                                <i class="bi bi-pencil-square"></i>
                                                <span>Edit Konten &amp; Foto</span>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- TABEL RINGKAS 5 KOLOM (OPSIONAL) -->
                    <div id="kecTableContainer" class="bento-card p-3" style="display: none;">
                        <div class="table-responsive border rounded-3">
                            <table class="table table-hover align-middle table-sm mb-0" id="tableKecamatanMaster">
                                <thead class="table-light small fw-bold text-uppercase" style="font-size: 11px;">
                                    <tr>
                                        <th class="py-2.5 px-3">#</th>
                                        <th class="py-2.5">FOTO &amp; KECAMATAN</th>
                                        <th class="py-2.5">PENDUDUK &amp; DESA</th>
                                        <th class="py-2.5">KOMODITAS DOMINAN</th>
                                        <th class="py-2.5">IPD &amp; STATUS</th>
                                        @if(!$admin->isOperatorDesa())
                                            <th class="py-2.5 text-center">AKSI</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody class="small" id="tbodyKecamatanMaster">
                                    @foreach($kecamatanList as $idx => $k)
                                        @php
                                            $kecDesaCount = $k['desa_count'] ?? count($k['desaList'] ?? $k['desa_list'] ?? []);
                                            $kecStatus = $k['status_ipd'] ?? 'Maju';
                                            $kecFoto = $k['foto'] ?? '/images/jadesta/kebun_kakao_totallang.jpg';
                                            $kecPopTotal = (int) ($k['penduduk_total'] ?? 0);
                                        @endphp
                                        <tr class="kec-master-row"
                                            data-index="{{ $idx + 1 }}"
                                            data-nama="{{ strtolower($k['nama'] ?? '') }}"
                                            data-kode="{{ strtolower($k['kode'] ?? '') }}"
                                            data-komoditas="{{ strtolower(($k['komoditas_dominan'] ?? '') . ' ' . ($k['komoditas'] ?? '') . ' ' . ($k['produk_unggulan'] ?? '')) }}"
                                            data-kec-json='@json($k)'>
                                            <td class="px-3 text-muted font-mono-num">{{ $idx + 1 }}</td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2.5 py-1">
                                                    <img src="{{ $kecFoto }}" alt="Foto {{ $k['nama'] ?? '' }}" class="rounded-2 border object-fit-cover flex-shrink-0" style="width: 40px; height: 48px;" onerror="this.src='/images/jadesta/kebun_kakao_totallang.jpg'">
                                                    <div>
                                                        <div class="fw-bold text-dark">{{ $k['nama'] ?? '-' }}</div>
                                                        <div class="font-mono-num text-muted" style="font-size: 10.5px;">{{ $k['kode'] ?? '-' }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="fw-bold font-mono-num text-dark">{{ number_format($kecPopTotal, 0, ',', '.') }} Jiwa</div>
                                                <div class="text-muted" style="font-size: 11px;">{{ $kecDesaCount }} Desa/Kelurahan</div>
                                            </td>
                                            <td style="max-width: 240px;">
                                                <div class="fw-semibold text-dark text-truncate">{{ $k['komoditas_dominan'] ?? ($k['komoditas'] ?? '-') }}</div>
                                                <div class="text-muted text-truncate" style="font-size: 10.5px;">{{ $k['tag'] ?? '-' }}</div>
                                            </td>
                                            <td>
                                                <span class="fw-bold font-mono-num text-success me-1">{{ number_format((float) ($k['ipd'] ?? 70), 1) }}</span>
                                                @if($kecStatus === 'Mandiri')
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Mandiri</span>
                                                @elseif($kecStatus === 'Maju')
                                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill">Maju</span>
                                                @else
                                                    <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill">Berkembang</span>
                                                @endif
                                            </td>
                                            @if(!$admin->isOperatorDesa())
                                                <td class="text-center">
                                                    <button type="button" onclick="editKecamatanFromRow(this)" class="btn btn-sm btn-emerald px-2.5 py-1 rounded-pill" style="font-size: 11.5px;">
                                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                                    </button>
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- VIEW 2: EDITOR SPLIT-SCREEN 2 KOLOM (TANPA POPUP SCROLL PANJANG) -->
                <div id="kecEditorView" style="display: none;">
                    <!-- Top Breadcrumb / Back Action -->
                    <div class="bento-card px-4 py-3 mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <button type="button" onclick="closeKecamatanEditor()" class="btn btn-sm btn-light border rounded-pill px-3 py-1.5 fw-semibold text-secondary d-flex align-items-center gap-1.5">
                                <i class="bi bi-arrow-left"></i>
                                <span>Kembali ke Daftar</span>
                            </button>
                            <div>
                                <h6 class="fw-bold mb-0" id="modalEditKecamatanTitle">Edit Kecamatan</h6>
                                <small class="text-muted" style="font-size: 11px;">Perubahan langsung terhubung ke kartu &amp; detail di <code>/portal/agregat</code></small>
                            </div>
                        </div>
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1.5 fw-semibold" style="font-size: 11px;">
                            <i class="bi bi-broadcast me-1"></i>Sinkron Real-Time
                        </span>
                    </div>

                    <form id="formKecamatanEditor" onsubmit="saveKecamatanModalData(event)" enctype="multipart/form-data">
                        <input type="hidden" id="editKecOriginalNama" value="">
                        <div class="row g-3 align-items-stretch">
                            <!-- KOLOM KIRI: LIVE PREVIEW KARTU PORTAL + GANTI FOTO MODERN -->
                            <div class="col-lg-4">
                                <div class="bento-card p-4 h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <span class="text-uppercase fw-bold text-muted" style="font-size: 10.5px; letter-spacing: 0.7px;">Live Preview Kartu</span>
                                            <span class="badge bg-light text-secondary border font-mono-num" style="font-size: 10px;">/portal/agregat</span>
                                        </div>

                                        <!-- Miniatur Kartu Vertikal Persis Portal Agregat -->
                                        <div class="mx-auto position-relative shadow-sm border" style="width: 220px; height: 320px; border-radius: 22px; overflow: hidden; background: #111827;">
                                            <img id="editKecFotoPreview" src="/images/jadesta/kebun_kakao_totallang.jpg" alt="Preview Kartu Kecamatan" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" onerror="this.src='/images/jadesta/kebun_kakao_totallang.jpg'">
                                            <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(to top, rgba(0,0,0,0.88) 0%, rgba(0,0,0,0.22) 50%, rgba(0,0,0,0.38) 100%);"></div>

                                            <div class="position-relative h-100 p-3.5 d-flex flex-column justify-content-between" style="z-index: 2;">
                                                <div class="d-flex align-items-start justify-content-between">
                                                    <div id="editKecPreviewVerticalTitle" class="d-flex align-items-start gap-2 text-white font-cinzel fw-bold" style="font-size: 17px; letter-spacing: 0.14em; line-height: 1.15; text-shadow: 0 2px 6px rgba(0,0,0,0.6);">
                                                        <!-- Stacked vertical letters populated by JS -->
                                                    </div>
                                                    <span id="editKecPreviewIndex" class="font-mono-num text-white-50 fw-bold" style="font-size: 12px;">01</span>
                                                </div>

                                                <div class="border-top border-white border-opacity-25 pt-2">
                                                    <div id="editKecPreviewPop" class="text-white fw-bold text-uppercase font-sans" style="font-size: 11px; letter-spacing: 1px;">0 PENDUDUK</div>
                                                    <div id="editKecPreviewTag" class="text-white-50 text-truncate mt-0.5" style="font-size: 10px;">Potensi Wilayah</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Kontrol Foto Clean -->
                                    <div class="mt-3 pt-3 border-top">
                                        <input type="file" id="editKecFotoFile" accept="image/jpeg,image/png,image/webp" onchange="previewKecamatanPhoto(this)" class="d-none">
                                        <label for="editKecFotoFile" class="btn btn-sm btn-outline-success w-100 rounded-pill fw-bold py-2 d-flex align-items-center justify-content-center gap-2 mb-2" style="cursor: pointer;">
                                            <i class="bi bi-cloud-arrow-up-fill"></i>
                                            <span>Upload Foto Baru</span>
                                        </label>
                                        <div class="text-center text-muted font-mono-num mb-2 text-truncate" style="font-size: 10.5px;" id="editKecPreviewLabel">Belum ada foto dipilih</div>

                                        <div class="mb-2">
                                            <select id="editKecFotoGallery" onchange="selectKecamatanGalleryPhoto(this.value)" class="form-select form-select-sm rounded-pill">
                                                <option value="">Atau pilih foto galeri bawaan...</option>
                                                @foreach(($kecamatanGallery ?? []) as $imgPath)
                                                    <option value="{{ $imgPath }}">{{ basename($imgPath) }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="text-center">
                                            <a href="javascript:void(0)" onclick="toggleManualFotoPath()" class="text-decoration-none text-muted" style="font-size: 11px;">
                                                <i class="bi bi-link-45deg"></i> Atur path gambar manual
                                            </a>
                                        </div>
                                        <div id="kecManualFotoPathWrap" class="mt-2" style="display: none;">
                                            <input type="text" id="editKecFoto" oninput="updateKecFotoPreviewPath(this.value)" class="form-control form-control-sm font-mono-num" placeholder="/images/kecamatan/katoi.jpg">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- KOLOM KANAN: FORM 3 TAB RINGKAS (TANPA SCROLL PANJANG) -->
                            <div class="col-lg-8">
                                <div class="bento-card p-4 h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <!-- 3 Tab Pill Navigation -->
                                        <div class="d-flex flex-wrap gap-2 pb-3 mb-4 border-bottom" id="kecEditorTabs">
                                            <button type="button" id="kecEdTabBtn-identitas" onclick="switchKecEditorTab('identitas')" class="btn btn-sm btn-emerald rounded-pill px-3 py-1.5 fw-bold d-flex align-items-center gap-1.5" style="font-size: 12px;">
                                                <i class="bi bi-geo-alt-fill"></i>
                                                <span>1. Identitas &amp; Peta</span>
                                            </button>
                                            <button type="button" id="kecEdTabBtn-komoditas" onclick="switchKecEditorTab('komoditas')" class="btn btn-sm btn-light border text-secondary rounded-pill px-3 py-1.5 fw-bold d-flex align-items-center gap-1.5" style="font-size: 12px;">
                                                <i class="bi bi-award-fill"></i>
                                                <span>2. Komoditas &amp; Unggulan</span>
                                            </button>
                                            <button type="button" id="kecEdTabBtn-populasi" onclick="switchKecEditorTab('populasi')" class="btn btn-sm btn-light border text-secondary rounded-pill px-3 py-1.5 fw-bold d-flex align-items-center gap-1.5" style="font-size: 12px;">
                                                <i class="bi bi-people-fill"></i>
                                                <span>3. Populasi &amp; Sektor</span>
                                            </button>
                                        </div>

                                        <!-- TAB 1: IDENTITAS & PETA -->
                                        <div id="kecEditorTabIdentitas" class="kec-editor-pane small">
                                            <div class="row g-3 mb-3">
                                                <div class="col-md-8">
                                                    <label class="form-label fw-bold">Nama Kecamatan <span class="text-danger">*</span></label>
                                                    <input type="text" id="editKecNama" oninput="updateKecLiveCardPreview()" class="form-control fw-bold" placeholder="Contoh: Katoi atau Lasusua">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold">Kode Wilayah</label>
                                                    <input type="text" id="editKecKode" class="form-control font-mono-num" placeholder="Otomatis (74.08.XX)">
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Tagline / Karakteristik Singkat</label>
                                                <input type="text" id="editKecTag" oninput="updateKecLiveCardPreview()" class="form-control" placeholder="Contoh: Pesisir & Agribisnis Cengkeh">
                                            </div>

                                            <div class="row g-3 mb-3">
                                                <div class="col-sm-4">
                                                    <label class="form-label fw-bold">Skor IPD <span class="text-muted fw-normal">(0–100)</span></label>
                                                    <input type="number" step="0.1" min="0" max="100" id="editKecIpd" class="form-control font-mono-num fw-bold" placeholder="72.5">
                                                </div>
                                                <div class="col-sm-4">
                                                    <label class="form-label fw-bold">Status Kemandirian</label>
                                                    <select id="editKecStatusIpd" class="form-select fw-bold">
                                                        <option value="Mandiri">Mandiri (IPD &ge; 70)</option>
                                                        <option value="Maju">Maju (50 &le; IPD &lt; 70)</option>
                                                        <option value="Berkembang">Berkembang (IPD &lt; 50)</option>
                                                    </select>
                                                </div>
                                                <div class="col-sm-4">
                                                    <label class="form-label fw-bold">Jumlah Desa / Kel.</label>
                                                    <input type="number" min="0" id="editKecDesaCount" class="form-control font-mono-num fw-bold" placeholder="6">
                                                </div>
                                            </div>

                                            <div class="row g-3">
                                                <div class="col-sm-6">
                                                    <label class="form-label fw-bold">Latitude <span class="text-muted fw-normal font-mono-num">(Lintang WebGIS)</span></label>
                                                    <input type="number" step="any" id="editKecLat" class="form-control font-mono-num" placeholder="-3.5291">
                                                </div>
                                                <div class="col-sm-6">
                                                    <label class="form-label fw-bold">Longitude <span class="text-muted fw-normal font-mono-num">(Bujur WebGIS)</span></label>
                                                    <input type="number" step="any" id="editKecLng" class="form-control font-mono-num" placeholder="120.9855">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- TAB 2: KOMODITAS & UNGGULAN -->
                                        <div id="kecEditorTabKomoditas" class="kec-editor-pane small" style="display: none;">
                                            <div class="row g-3 mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">Komoditas Utama Dominan <span class="text-muted fw-normal">(Panel Kiri)</span></label>
                                                    <input type="text" id="editKecKomoditasDominan" class="form-control fw-bold" placeholder="Contoh: Kakao atau Cengkeh">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">Daftar Komoditas Wilayah</label>
                                                    <input type="text" id="editKecKomoditas" class="form-control" placeholder="Contoh: Kakao, Cengkeh, Kelapa">
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Potensi Utama / Deskripsi Wilayah</label>
                                                <textarea id="editKecPotensi" rows="2" class="form-control" placeholder="Deskripsi potensi agribisnis & sektor unggulan kecamatan..."></textarea>
                                            </div>

                                            <div class="row g-3 mb-3">
                                                <div class="col-md-8">
                                                    <label class="form-label fw-bold">Produk Unggulan Terdata <span class="text-muted fw-normal">(pisahkan dengan koma)</span></label>
                                                    <input type="text" id="editKecProdukUnggulan" oninput="renderKecProdukChipPreview()" class="form-control" placeholder="Contoh: SALAK, GULA AREN, MINYAK NILAM">
                                                    <div id="editKecProdukChipPreview" class="d-flex flex-wrap gap-1.5 mt-2"></div>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold">Jml Desa Produk Khas</label>
                                                    <input type="number" min="0" id="editKecProdukDesaCount" class="form-control font-mono-num fw-bold" placeholder="0">
                                                </div>
                                            </div>

                                            <div>
                                                <label class="form-label fw-bold">Wisata / ODTW Unggulan</label>
                                                <input type="text" id="editKecOdtw" class="form-control" placeholder="Contoh: Pantai Berova, Danau Biru Walasiho">
                                            </div>
                                        </div>

                                        <!-- TAB 3: POPULASI & INDIKATOR PORTAL -->
                                        <div id="kecEditorTabPopulasi" class="kec-editor-pane small" style="display: none;">
                                            <div class="p-3 rounded-3 bg-light border mb-3">
                                                <div class="fw-bold text-dark mb-2" style="font-size: 11.5px;">
                                                    <i class="bi bi-people-fill text-success me-1"></i>Data Penduduk (Tampil di Kartu &amp; Sektor Kependudukan)
                                                </div>
                                                <div class="row g-3">
                                                    <div class="col-sm-4">
                                                        <label class="form-label fw-semibold mb-1">Penduduk Laki-laki (L)</label>
                                                        <input type="number" min="0" id="editKecPendudukL" oninput="recalcKecPendudukTotal()" class="form-control font-mono-num" placeholder="0">
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <label class="form-label fw-semibold mb-1">Penduduk Perempuan (P)</label>
                                                        <input type="number" min="0" id="editKecPendudukP" oninput="recalcKecPendudukTotal()" class="form-control font-mono-num" placeholder="0">
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <label class="form-label fw-bold mb-1 text-success">Total Penduduk (Card)</label>
                                                        <input type="number" min="0" id="editKecPendudukTotal" oninput="updateKecLiveCardPreview()" class="form-control font-mono-num fw-bold border-success-subtle" placeholder="0">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="fw-bold text-dark mb-2" style="font-size: 11.5px;">
                                                <i class="bi bi-buildings-fill text-success me-1"></i>Ringkasan Indikator 7 Sektor PODES (/portal/agregat)
                                            </div>
                                            <div class="row g-3 mb-2">
                                                <div class="col-sm-4">
                                                    <label class="form-label fw-semibold mb-1">Unit IMK</label>
                                                    <input type="number" min="0" id="editKecImk" class="form-control font-mono-num fw-bold" placeholder="0">
                                                </div>
                                                <div class="col-sm-4">
                                                    <label class="form-label fw-semibold mb-1">BUMDes (Unit)</label>
                                                    <input type="number" min="0" id="editKecBumdes" class="form-control font-mono-num fw-bold" placeholder="0">
                                                </div>
                                                <div class="col-sm-4">
                                                    <label class="form-label fw-semibold mb-1">Listrik PLN (KK)</label>
                                                    <input type="number" min="0" id="editKecPlnKk" class="form-control font-mono-num fw-bold" placeholder="0">
                                                </div>
                                            </div>
                                            <div class="row g-3">
                                                <div class="col-sm-6">
                                                    <label class="form-label fw-semibold mb-1">Total Sarana Sekolah</label>
                                                    <input type="number" min="0" id="editKecSekolah" class="form-control font-mono-num" placeholder="0">
                                                </div>
                                                <div class="col-sm-6">
                                                    <label class="form-label fw-semibold mb-1">Total Fasilitas Kesehatan (Faskes)</label>
                                                    <input type="number" min="0" id="editKecFaskes" class="form-control font-mono-num" placeholder="0">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- STICKY FORM FOOTER -->
                                    <div class="pt-3 mt-4 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                                        <small class="text-muted">Pastikan data sudah sesuai sebelum menyimpan ke basis data.</small>
                                        <div class="d-flex align-items-center gap-2">
                                            <button type="button" onclick="closeKecamatanEditor()" class="btn btn-sm btn-light border rounded-pill px-3.5 py-1.5 fw-semibold">Batal</button>
                                            <button type="submit" id="btnSaveKecamatanModal" class="btn btn-sm btn-emerald rounded-pill px-4 py-1.5 fw-bold">
                                                <i class="bi bi-check2-circle me-1"></i>Simpan Kecamatan &amp; Foto
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- =================================================================
                 TAB 3C: RINGKASAN AGREGAT PORTAL KABUPATEN KOLAKA UTARA
                 ================================================================= -->
            @if(!$admin->isOperatorDesa())
                @php
                    $aggAct = $portalAggregate['active'] ?? [];
                    $aggDef = $portalAggregate['defaults'] ?? [];
                    $aggIsCustom = !empty($portalAggregate['is_custom']);
                @endphp
                <div id="tabContentAggregate" style="display: none;">
                    <!-- Header Bento Card -->
                    <div class="bento-card p-3 p-md-4 mb-3">
                        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                            <div class="min-w-0">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <h5 class="fw-bold mb-0 text-dark">Ringkasan Agregat Kabupaten Kolaka Utara</h5>
                                    <span id="aggModeStatusBadge" class="badge {{ $aggIsCustom ? 'bg-warning-subtle text-warning border border-warning-subtle' : 'bg-success-subtle text-success border border-success-subtle' }} rounded-pill px-2.5 py-1 fw-bold" style="font-size: 11px;">
                                        {{ $aggIsCustom ? 'Mode Edit Manual Aktif' : 'Mode Hitung Otomatis' }}
                                    </span>
                                </div>
                                <small class="text-muted d-block">
                                    Edit langsung 4 kartu statistik pada <code>/portal/agregat</code> serta KPI Beranda <code>/portal</code> &amp; Tentang Madani.
                                </small>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                                <a href="/portal/agregat" target="_blank" class="btn btn-sm btn-light border rounded-pill px-3 d-inline-flex align-items-center gap-1.5 text-secondary fw-semibold text-nowrap" style="height: 36px; font-size: 12px;">
                                    <i class="bi bi-box-arrow-up-right text-success"></i>
                                    <span>Lihat /portal/agregat</span>
                                </a>
                                <button type="button" onclick="savePortalAggregateData(null, 'reset')" id="btnResetPortalAggregate" class="btn btn-sm btn-light border rounded-pill px-3 d-inline-flex align-items-center gap-1.5 text-danger fw-semibold text-nowrap" style="height: 36px; font-size: 12px;">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    <span>Reset ke Otomatis</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Form Editor 4 Kartu -->
                    <form id="formPortalAggregate" onsubmit="savePortalAggregateData(event, 'save')">
                        <div class="row g-3 mb-3">
                            <!-- Kartu 01: Total Penduduk Riil -->
                            <div class="col-lg-6">
                                <div class="bento-card p-4 h-100 small">
                                    <div class="d-flex align-items-center justify-content-between pb-2.5 mb-3 border-bottom">
                                        <span class="fw-bold text-dark"><span class="badge bg-success-subtle text-success rounded-pill me-1.5 font-mono-num">01</span>Total Penduduk Riil</span>
                                        <button type="button" onclick="calcAggregateTotalPenduduk()" class="btn btn-sm btn-light border rounded-pill px-2.5 py-0.5 fw-semibold text-success" style="font-size: 11px;">
                                            Hitung L + P
                                        </button>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-sm-4">
                                            <label class="form-label fw-semibold">Penduduk Laki-laki (L)</label>
                                            <input type="number" min="0" id="aggInputPendudukL" oninput="onAggregateLPInput()" class="form-control font-mono-num fw-bold rounded-3" value="{{ (int) ($aggAct['total_penduduk_l'] ?? 0) }}" required>
                                        </div>
                                        <div class="col-sm-4">
                                            <label class="form-label fw-semibold">Penduduk Perempuan (P)</label>
                                            <input type="number" min="0" id="aggInputPendudukP" oninput="onAggregateLPInput()" class="form-control font-mono-num fw-bold rounded-3" value="{{ (int) ($aggAct['total_penduduk_p'] ?? 0) }}" required>
                                        </div>
                                        <div class="col-sm-4">
                                            <label class="form-label fw-bold text-success">Total Penduduk</label>
                                            <input type="number" min="0" id="aggInputPendudukTotal" oninput="updatePortalAggregatePreview()" class="form-control font-mono-num fw-bold border-success-subtle rounded-3" value="{{ (int) ($aggAct['total_penduduk'] ?? 0) }}" required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Kartu 02: Rata-rata Kepadatan & Cakupan -->
                            <div class="col-lg-6">
                                <div class="bento-card p-4 h-100 small">
                                    <div class="d-flex align-items-center justify-content-between pb-2.5 mb-3 border-bottom">
                                        <span class="fw-bold text-dark"><span class="badge bg-success-subtle text-success rounded-pill me-1.5 font-mono-num">02</span>Rata-Rata Kepadatan &amp; Cakupan Wilayah</span>
                                        <span class="text-muted font-mono-num" style="font-size: 10.5px;">Jiwa/km&sup2;</span>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-sm-4">
                                            <label class="form-label fw-bold text-success">Rata Kepadatan</label>
                                            <input type="number" step="0.1" min="0" id="aggInputKepadatan" oninput="updatePortalAggregatePreview()" class="form-control font-mono-num fw-bold rounded-3" value="{{ number_format((float) ($aggAct['kepadatan_rata'] ?? 241.8), 1, '.', '') }}" required>
                                        </div>
                                        <div class="col-sm-4">
                                            <label class="form-label fw-semibold">Jml Kecamatan</label>
                                            <input type="number" min="0" id="aggInputTotalKecamatan" oninput="updatePortalAggregatePreview()" class="form-control font-mono-num fw-bold rounded-3" value="{{ (int) ($aggAct['total_kecamatan'] ?? 15) }}" required>
                                        </div>
                                        <div class="col-sm-4">
                                            <label class="form-label fw-semibold">Jml Desa / Kel.</label>
                                            <input type="number" min="0" id="aggInputTotalDesa" oninput="updatePortalAggregatePreview()" class="form-control font-mono-num fw-bold rounded-3" value="{{ (int) ($aggAct['total_desa'] ?? 133) }}" required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Kartu 03: Rasio Jenis Kelamin -->
                            <div class="col-lg-6">
                                <div class="bento-card p-4 h-100 small">
                                    <div class="d-flex align-items-center justify-content-between pb-2.5 mb-3 border-bottom">
                                        <span class="fw-bold text-dark"><span class="badge bg-success-subtle text-success rounded-pill me-1.5 font-mono-num">03</span>Rasio Jenis Kelamin &amp; Metadata Header</span>
                                        <button type="button" onclick="calcAggregateSexRatio()" class="btn btn-sm btn-light border rounded-pill px-2.5 py-0.5 fw-semibold text-success" style="font-size: 11px;">
                                            Hitung dari L / P
                                        </button>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-sm-4">
                                            <label class="form-label fw-bold text-success">Rasio L / 100 P</label>
                                            <input type="number" step="0.1" min="0" id="aggInputSexRatio" oninput="updatePortalAggregatePreview()" class="form-control font-mono-num fw-bold rounded-3" value="{{ number_format((float) ($aggAct['rasio_jenis_kelamin'] ?? 104.9), 1, '.', '') }}" required>
                                        </div>
                                        <div class="col-sm-4">
                                            <label class="form-label fw-semibold">Judul Seksi Portal</label>
                                            <input type="text" id="aggInputJudul" oninput="updatePortalAggregatePreview()" class="form-control rounded-3" value="{{ $aggAct['judul_ringkasan'] ?? 'Ringkasan Agregat Kabupaten Kolaka Utara' }}">
                                        </div>
                                        <div class="col-sm-4">
                                            <label class="form-label fw-semibold">Label Sumber Kanan</label>
                                            <input type="text" id="aggInputSumber" oninput="updatePortalAggregatePreview()" class="form-control rounded-3" value="{{ $aggAct['label_sumber'] ?? 'BPS PODES 2025' }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Kartu 04: Sentra IMK & Kelistrikan PLN -->
                            <div class="col-lg-6">
                                <div class="bento-card p-4 h-100 small">
                                    <div class="d-flex align-items-center justify-content-between pb-2.5 mb-3 border-bottom">
                                        <span class="fw-bold text-dark"><span class="badge bg-success-subtle text-success rounded-pill me-1.5 font-mono-num">04</span>Sentra IMK &amp; Rasio Kelistrikan PLN</span>
                                        <span class="text-muted font-mono-num" style="font-size: 10.5px;">Ekonomi &amp; Energi</span>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-sm-4">
                                            <label class="form-label fw-bold text-success">Sentra &amp; IMK (Unit)</label>
                                            <input type="number" min="0" id="aggInputImk" oninput="updatePortalAggregatePreview()" class="form-control font-mono-num fw-bold rounded-3" value="{{ (int) ($aggAct['total_imk'] ?? 0) }}" required>
                                        </div>
                                        <div class="col-sm-4">
                                            <label class="form-label fw-bold">Listrik PLN (%)</label>
                                            <input type="number" step="0.01" min="0" max="100" id="aggInputRasioListrik" oninput="updatePortalAggregatePreview()" class="form-control font-mono-num fw-bold rounded-3" value="{{ number_format((float) ($aggAct['rasio_listrik'] ?? 91.50), 2, '.', '') }}" required>
                                        </div>
                                        <div class="col-sm-4">
                                            <label class="form-label fw-semibold">Berlistrik PLN (KK)</label>
                                            <input type="number" min="0" id="aggInputPlnKk" oninput="onAggregatePlnKkInput()" class="form-control font-mono-num fw-bold rounded-3" value="{{ (int) ($aggAct['total_pln_kk'] ?? 0) }}" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Aksi -->
                        <div class="bento-card p-3 p-md-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                            <div>
                                <div class="small fw-semibold text-dark" id="aggLastUpdatedInfo">
                                    @if($aggIsCustom && !empty($portalAggregate['updated_at']))
                                        Diubah manual pada <strong>{{ $portalAggregate['updated_at'] }}</strong> oleh {{ $portalAggregate['updated_by'] ?? 'Administrator' }}
                                    @else
                                        Nilai saat ini dihitung otomatis dari akumulasi Master Kecamatan &amp; data PODES 2025.
                                    @endif
                                </div>
                                <small class="text-muted" style="font-size: 11px;">Klik <strong>Reset ke Otomatis</strong> kapan saja jika ingin angka kembali mengikuti penjumlahan Master Kecamatan.</small>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                                <button type="button" onclick="fillAggregateFromDefaults()" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1.5 fw-bold">
                                    <i class="bi bi-calculator me-1"></i>Isi Hitungan Otomatis
                                </button>
                                <button type="submit" id="btnSavePortalAggregate" class="btn btn-sm btn-emerald rounded-pill px-4 py-1.5 fw-bold">
                                    <i class="bi bi-check2-circle me-1"></i>Simpan &amp; Publikasikan ke Portal
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- =================================================================
                     TAB 3D: MANAJEMEN GALERI FOTO DESA CANTIK (/descan)
                     ================================================================= -->
                <div id="tabContentGaleri" style="display: none;">
                    <!-- SUB-TAB SWITCHER: SECTION BERANDA (/portal) vs GALERI (/descan) -->
                    <div class="bento-card p-2.5 mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <button type="button" id="btnSubTabShowcase" onclick="switchLayoutSubTab('showcase')" class="btn btn-sm btn-emerald rounded-pill px-3.5 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5" style="font-size: 12px;">
                                <i class="bi bi-layout-text-window-reverse"></i>
                                <span>Section Beranda (/portal)</span>
                                <span class="badge bg-white text-success rounded-pill font-mono-num" id="subTabShowcaseBadge" style="font-size: 10px;">{{ count($portalShowcaseList ?? []) }}</span>
                            </button>
                            <button type="button" id="btnSubTabGaleri" onclick="switchLayoutSubTab('galeri')" class="btn btn-sm btn-light border rounded-pill px-3.5 py-1.5 fw-semibold text-secondary d-inline-flex align-items-center gap-1.5" style="font-size: 12px;">
                                <i class="bi bi-images"></i>
                                <span>Galeri Desa Cantik (/descan)</span>
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill font-mono-num" id="subTabGaleriBadge" style="font-size: 10px;">{{ count($descanGaleriList ?? []) }}</span>
                            </button>
                        </div>
                        <small class="text-muted px-2 d-none d-md-inline" style="font-size: 11px;">
                            Pilih bagian tampilan yang ingin ditambah, diubah, atau dihapus.
                        </small>
                    </div>

                    <!-- =================================================================
                         SUB-PANEL 1: SECTION BERANDA (/portal) - ZIG-ZAG SHOWCASE
                         ================================================================= -->
                    <div id="subPanelShowcase">
                        <!-- VIEW 1: DIREKTORI SECTION BERANDA -->
                        <div id="showcaseDirectoryView">
                            <div class="bento-card p-3 p-md-4 mb-3">
                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                                    <div class="min-w-0">
                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                            <h5 class="fw-bold mb-0 text-dark">Section Cerita Wilayah — Beranda (/portal)</h5>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 font-mono-num" style="font-size: 11px;">
                                                <span id="showcaseHeaderCount">{{ count($portalShowcaseList ?? []) }}</span> Section
                                            </span>
                                        </div>
                                        <small class="text-muted d-block">
                                            Tambah, edit, atau hapus item foto &amp; cerita desa yang tampil zig-zag pada halaman utama <code>/portal</code>.
                                        </small>
                                    </div>

                                    <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                                        <a href="/portal" target="_blank" class="btn btn-sm btn-light border rounded-pill px-3 d-inline-flex align-items-center gap-1.5 text-secondary fw-semibold text-nowrap" style="height: 36px; font-size: 12px;">
                                            <i class="bi bi-box-arrow-up-right text-success"></i>
                                            <span>Lihat /portal</span>
                                        </a>
                                        <button type="button" onclick="resetPortalShowcaseData()" id="btnResetPortalShowcase" class="btn btn-sm btn-light border rounded-pill px-3 d-inline-flex align-items-center gap-1.5 text-danger fw-semibold text-nowrap" style="height: 36px; font-size: 12px;">
                                            <i class="bi bi-arrow-counterclockwise"></i>
                                            <span>Reset Default</span>
                                        </button>
                                        <button type="button" onclick="openNewShowcaseEditor()" class="btn btn-sm btn-emerald rounded-pill px-3.5 d-inline-flex align-items-center gap-1.5 fw-bold text-nowrap" style="height: 36px; font-size: 12px;">
                                            <i class="bi bi-plus-circle-fill"></i>
                                            <span>Tambah Section</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Grid Kartu Section Beranda -->
                            <div id="showcaseGridContainer" class="row g-3">
                                @foreach(($portalShowcaseList ?? []) as $sIdx => $sc)
                                    <div class="col-12 col-sm-6 col-xl-4 showcase-card-col" data-id="{{ $sc['id'] ?? '' }}">
                                        <div class="bento-card overflow-hidden h-100 d-flex flex-column">
                                            <div class="position-relative" style="aspect-ratio: 16/9; background: #0f172a;">
                                                <img src="{{ $sc['img'] ?? '/images/jadesta/danau_biru_walasiho.jpg' }}"
                                                     alt="{{ $sc['title'] ?? '' }}"
                                                     class="w-full h-full w-100 h-100 object-fit-cover"
                                                     onerror="this.src='/images/jadesta/danau_biru_walasiho.jpg'">
                                                <div class="position-absolute top-0 start-0 end-0 p-2.5 d-flex align-items-center justify-content-between gap-2">
                                                    <span class="badge bg-dark bg-opacity-75 text-white border border-white border-opacity-25 rounded-pill font-mono-num" style="font-size: 10px;">
                                                        Baris #{{ $sIdx + 1 }} · {{ ($sIdx % 2 === 0) ? 'Foto Kiri' : 'Foto Kanan' }}
                                                    </span>
                                                    @if(!empty($sc['watermark']))
                                                        <span class="badge bg-success text-white rounded-pill fw-bold text-truncate" style="font-size: 9.5px; max-width: 48%;">
                                                            {{ $sc['watermark'] }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between gap-2.5 bg-white">
                                                <div>
                                                    @if(!empty($sc['badge']))
                                                        <div class="text-uppercase fw-bold text-primary mb-1" style="font-size: 10px; letter-spacing: 0.4px;">{{ $sc['badge'] }}</div>
                                                    @endif
                                                    <h6 class="fw-bold text-dark mb-1 text-truncate" title="{{ $sc['title'] ?? '' }}">{{ $sc['title'] ?? '-' }}</h6>
                                                    <p class="text-muted mb-0" style="font-size: 11.5px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $sc['desc'] ?? '' }}</p>
                                                </div>
                                                <div class="pt-2 border-top d-flex align-items-center gap-2">
                                                    <button type="button" onclick="editShowcaseById('{{ $sc['id'] ?? '' }}')" class="btn btn-sm btn-outline-success flex-grow-1 rounded-pill fw-bold py-1 d-flex align-items-center justify-content-center gap-1" style="font-size: 11.5px;">
                                                        <i class="bi bi-pencil-square"></i>
                                                        <span>Edit</span>
                                                    </button>
                                                    <button type="button" onclick="deleteShowcaseById('{{ $sc['id'] ?? '' }}')" class="btn btn-sm btn-outline-danger rounded-pill fw-bold px-2.5 py-1 d-flex align-items-center justify-content-center" style="font-size: 11.5px;" title="Hapus Section">
                                                        <i class="bi bi-trash3"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div id="showcaseEmptyState" class="bento-card p-5 text-center mt-3" style="display: {{ empty($portalShowcaseList) ? 'block' : 'none' }};">
                                <div class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                                    <i class="bi bi-layout-text-window-reverse fs-5"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Belum Ada Item Section Beranda</h6>
                                <p class="text-muted small mb-3">Tambahkan section baru atau kembalikan ke 5 item bawaan.</p>
                                <button type="button" onclick="openNewShowcaseEditor()" class="btn btn-sm btn-emerald rounded-pill px-3.5 fw-bold">
                                    <i class="bi bi-plus-circle me-1"></i>Tambah Section
                                </button>
                            </div>
                        </div>

                        <!-- VIEW 2: EDITOR 2-KOLOM TAMBAH / EDIT SECTION BERANDA -->
                        <div id="showcaseEditorView" style="display: none;">
                            <div class="bento-card p-3 p-md-4 mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <div class="d-flex align-items-center gap-2.5">
                                    <button type="button" onclick="closeShowcaseEditor()" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold d-flex align-items-center gap-1.5">
                                        <i class="bi bi-arrow-left"></i>
                                        <span>Kembali</span>
                                    </button>
                                    <div>
                                        <h6 class="fw-bold mb-0 text-dark" id="showcaseEditorTitle">Tambah Section Beranda</h6>
                                        <small class="text-muted" style="font-size: 11px;">Perubahan langsung tersimpan ke halaman Beranda <code>/portal</code></small>
                                    </div>
                                </div>
                                <button type="button" onclick="closeShowcaseEditor()" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold" style="font-size: 12px;">
                                    Batal
                                </button>
                            </div>

                            <form id="formPortalShowcase" onsubmit="savePortalShowcaseData(event)" enctype="multipart/form-data">
                                <input type="hidden" id="editShowcaseId" value="">
                                <div class="row g-3">
                                    <div class="col-lg-7">
                                        <div class="bento-card p-3 p-md-4">
                                            <div class="row g-3">
                                                <div class="col-12">
                                                    <label class="form-label small fw-bold mb-1">Judul Section / Nama Desa <span class="text-danger">*</span></label>
                                                    <input type="text" id="editShowcaseTitle" class="form-control form-control-sm rounded-3" placeholder="Contoh: Desa Walasiho (Danau Biru)" required oninput="updateShowcaseLivePreview()">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold mb-1">Watermark Teks Latar</label>
                                                    <input type="text" id="editShowcaseWatermark" class="form-control form-control-sm rounded-3" placeholder="Contoh: Kecamatan Wawo" oninput="updateShowcaseLivePreview()">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold mb-1">Label Kecil (Opsional)</label>
                                                    <input type="text" id="editShowcaseBadge" class="form-control form-control-sm rounded-3" placeholder="Contoh: Ibukota Kabupaten" oninput="updateShowcaseLivePreview()">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold mb-1">Nuansa Glow Latar</label>
                                                    <select id="editShowcaseGlow" class="form-select form-select-sm rounded-3" onchange="updateShowcaseLivePreview()">
                                                        <option value="emerald">Emerald (Hijau)</option>
                                                        <option value="blue">Blue (Biru)</option>
                                                        <option value="teal">Teal (Toska)</option>
                                                        <option value="amber">Amber (Kuning Hangat)</option>
                                                        <option value="cyan">Cyan (Biru Langit)</option>
                                                    </select>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label small fw-bold mb-1">Deskripsi Singkat <span class="text-danger">*</span></label>
                                                    <textarea id="editShowcaseDesc" rows="3" class="form-control form-control-sm rounded-3" placeholder="Tuliskan deskripsi singkat potensi desa/wilayah..." required oninput="updateShowcaseLivePreview()"></textarea>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label small fw-bold mb-1">Unggah Foto Baru (JPG/PNG/WEBP, maks 4 MB)</label>
                                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                                        <label for="editShowcaseImgFile" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold mb-0" style="cursor: pointer;">
                                                            <i class="bi bi-cloud-arrow-up me-1"></i>Pilih File Foto
                                                        </label>
                                                        <input type="file" id="editShowcaseImgFile" accept=".jpg,.jpeg,.png,.webp" class="d-none" onchange="onShowcaseFileSelected(this)">
                                                        <span id="editShowcaseFileLabel" class="small text-muted">Belum ada berkas foto dipilih</span>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label small fw-bold mb-1">Atau URL / Path Gambar</label>
                                                    <input type="text" id="editShowcaseImgUrl" class="form-control form-control-sm rounded-3 font-mono-num" placeholder="/images/jadesta/danau_biru_walasiho.jpg" oninput="updateShowcaseLivePreview()">
                                                </div>
                                                <div class="col-12 pt-2 d-flex justify-content-end gap-2">
                                                    <button type="button" onclick="closeShowcaseEditor()" class="btn btn-sm btn-light border rounded-pill px-3.5 fw-semibold">Batal</button>
                                                    <button type="submit" id="btnSaveShowcase" class="btn btn-sm btn-emerald rounded-pill px-4 fw-bold">
                                                        <i class="bi bi-check2-circle me-1"></i>Simpan Section
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-5">
                                        <div class="bento-card p-3 p-md-4 h-100">
                                            <div class="small fw-bold text-uppercase text-muted mb-2" style="font-size: 11px;">Pratinjau Section Beranda</div>
                                            <div class="border rounded-4 overflow-hidden bg-white p-3">
                                                <div class="rounded-4 overflow-hidden mb-3" style="aspect-ratio: 4/3; background: #0f172a;">
                                                    <img id="showcasePreviewImg" src="/images/jadesta/danau_biru_walasiho.jpg" alt="Preview" class="w-100 h-100 object-fit-cover">
                                                </div>
                                                <div class="position-relative">
                                                    <div id="showcasePreviewWatermark" class="text-muted fst-italic" style="font-size: 12px; opacity: 0.7;">Kecamatan Wawo</div>
                                                    <h5 id="showcasePreviewTitle" class="fw-black text-dark mb-1 text-uppercase">Desa Walasiho (Danau Biru)</h5>
                                                    <span id="showcasePreviewBadge" class="badge bg-primary-subtle text-primary rounded-pill mb-2" style="display: none; font-size: 10px;"></span>
                                                    <p id="showcasePreviewDesc" class="text-muted small mb-0">Deskripsi singkat potensi desa akan tampil di sini.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- =================================================================
                         SUB-PANEL 2: GALERI DESA CANTIK (/descan)
                         ================================================================= -->
                    <div id="subPanelGaleri" style="display: none;">
                    <!-- VIEW 1: DIREKTORI KARTU GALERI -->
                    <div id="galeriDirectoryView">
                        <div class="bento-card p-3 p-md-4 mb-3">
                            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 pb-3 mb-3 border-bottom">
                                <div class="min-w-0">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <h5 class="fw-bold mb-0 text-dark">Manajemen Galeri Desa Cantik (/descan)</h5>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 font-mono-num" style="font-size: 11px;">
                                            <span id="galeriHeaderCount">{{ count($descanGaleriList ?? []) }}</span> Foto
                                        </span>
                                    </div>
                                    <small class="text-muted d-block">
                                        Tambah, ubah, edit, atau hapus foto dokumentasi yang tampil di menu <strong>Galeri</strong> pada halaman <code>/descan</code>.
                                    </small>
                                </div>

                                <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                                    <a href="/descan" target="_blank" class="btn btn-sm btn-light border rounded-pill px-3 d-inline-flex align-items-center gap-1.5 text-secondary fw-semibold text-nowrap" style="height: 36px; font-size: 12px;">
                                        <i class="bi bi-box-arrow-up-right text-success"></i>
                                        <span>Lihat /descan</span>
                                    </a>
                                    <button type="button" onclick="resetDescanGaleriData()" id="btnResetDescanGaleri" class="btn btn-sm btn-light border rounded-pill px-3 d-inline-flex align-items-center gap-1.5 text-danger fw-semibold text-nowrap" style="height: 36px; font-size: 12px;">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                        <span>Reset Default</span>
                                    </button>
                                    <button type="button" onclick="openNewGaleriEditor()" class="btn btn-sm btn-emerald rounded-pill px-3.5 d-inline-flex align-items-center gap-1.5 fw-bold text-nowrap" style="height: 36px; font-size: 12px;">
                                        <i class="bi bi-plus-circle-fill"></i>
                                        <span>Tambah Foto Galeri</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Pencarian & Filter Kategori -->
                            <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center justify-content-between gap-2.5">
                                <div class="search-pill-box d-flex align-items-center px-3 gap-2" style="width: 100%; max-width: 340px;">
                                    <i class="bi bi-search text-muted flex-shrink-0" style="font-size: 13px;"></i>
                                    <input type="text" id="inputSearchGaleri" onkeyup="filterGaleriCards()" placeholder="Cari judul, desa, atau deskripsi..." class="form-control form-control-sm border-0 bg-transparent shadow-none p-0 text-dark" style="font-size: 12.5px;">
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                    <span class="text-muted small fw-semibold d-none d-md-inline" style="font-size: 11.5px;">Kategori:</span>
                                    <select id="filterGaleriCategory" onchange="filterGaleriCards()" class="form-select form-select-sm rounded-pill fw-semibold" style="width: auto; min-width: 190px; font-size: 12px;">
                                        <option value="all">Semua Kategori</option>
                                        <option value="pembinaan">Pembinaan BPS</option>
                                        <option value="potensi">Potensi &amp; Kakao</option>
                                        <option value="bahari">Pesona Bahari &amp; Alam</option>
                                        <option value="pelayanan">Pelayanan Desa</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Grid Kartu Galeri -->
                        <div id="galeriGridContainer" class="row g-3">
                            @foreach(($descanGaleriList ?? []) as $g)
                                @php
                                    $gCat = $g['cat'] ?? 'pembinaan';
                                    $gCatLabel = \App\Http\Controllers\AdminController::DESCAN_GALERI_CATEGORIES[$gCat] ?? 'Pembinaan BPS';
                                @endphp
                                <div class="col-12 col-sm-6 col-xl-4 col-xxl-3 galeri-card-col"
                                     data-id="{{ $g['id'] ?? '' }}"
                                     data-cat="{{ $gCat }}"
                                     data-search="{{ strtolower(($g['title'] ?? '') . ' ' . ($g['desc'] ?? '') . ' ' . ($g['desa'] ?? '') . ' ' . ($g['badge'] ?? '')) }}">
                                    <div class="bento-card overflow-hidden h-100 d-flex flex-column">
                                        <div class="position-relative" style="aspect-ratio: 16/9; background: #0f172a;">
                                            <img src="{{ $g['img'] ?? '/images/desa-cantik-hero.jpg' }}"
                                                 alt="{{ $g['title'] ?? '' }}"
                                                 class="w-100 h-100 object-fit-cover"
                                                 onerror="this.src='/images/desa-cantik-hero.jpg'">
                                            <div class="position-absolute top-0 start-0 end-0 p-2.5 d-flex align-items-center justify-content-between gap-2">
                                                <span class="badge bg-dark bg-opacity-75 text-white border border-white border-opacity-25 rounded-pill text-truncate" style="font-size: 10px; max-width: 55%;">
                                                    <i class="bi bi-geo-alt-fill text-emerald-300 me-1"></i>{{ $g['desa'] ?? '-' }}
                                                </span>
                                                <span class="badge bg-success text-white rounded-pill fw-bold text-truncate" style="font-size: 9.5px; max-width: 42%;">
                                                    {{ $g['badge'] ?? $gCatLabel }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between gap-2.5 bg-white">
                                            <div>
                                                <div class="text-uppercase fw-bold text-success mb-1" style="font-size: 10px; letter-spacing: 0.5px;">{{ $gCatLabel }}</div>
                                                <h6 class="fw-bold text-dark mb-1 text-truncate" title="{{ $g['title'] ?? '' }}">{{ $g['title'] ?? '-' }}</h6>
                                                <p class="text-muted mb-0" style="font-size: 11.5px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $g['desc'] ?? '' }}</p>
                                            </div>
                                            <div class="pt-2 border-top d-flex align-items-center gap-2">
                                                <button type="button" onclick="editGaleriById('{{ $g['id'] ?? '' }}')" class="btn btn-sm btn-outline-success flex-grow-1 rounded-pill fw-bold py-1 d-flex align-items-center justify-content-center gap-1" style="font-size: 11.5px;">
                                                    <i class="bi bi-pencil-square"></i>
                                                    <span>Edit</span>
                                                </button>
                                                <button type="button" onclick="deleteGaleriById('{{ $g['id'] ?? '' }}')" class="btn btn-sm btn-outline-danger rounded-pill fw-bold px-2.5 py-1 d-flex align-items-center justify-content-center" style="font-size: 11.5px;" title="Hapus Foto">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div id="galeriEmptyState" class="bento-card p-5 text-center mt-3" style="display: none;">
                            <div class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                                <i class="bi bi-images fs-5"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Belum Ada Foto Galeri yang Sesuai</h6>
                            <p class="text-muted small mb-3">Ubah kata kunci pencarian atau tambahkan foto dokumentasi baru.</p>
                            <button type="button" onclick="openNewGaleriEditor()" class="btn btn-sm btn-emerald rounded-pill px-3.5 fw-bold">
                                <i class="bi bi-plus-circle me-1"></i>Tambah Foto Galeri
                            </button>
                        </div>
                    </div>

                    <!-- VIEW 2: EDITOR 2-KOLOM TAMBAH / EDIT FOTO GALERI -->
                    <div id="galeriEditorView" style="display: none;">
                        <div class="bento-card p-3 p-md-4 mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2.5">
                                <button type="button" onclick="closeGaleriEditor()" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold d-flex align-items-center gap-1.5">
                                    <i class="bi bi-arrow-left"></i>
                                    <span>Kembali</span>
                                </button>
                                <div class="ps-2 border-start">
                                    <h6 class="fw-bold mb-0" id="galeriEditorTitle">Tambah Foto Galeri</h6>
                                    <small class="text-muted" style="font-size: 11px;">Perubahan langsung tersinkron ke modal Galeri halaman <code>/descan</code></small>
                                </div>
                            </div>
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1.5 fw-semibold" style="font-size: 11px;">
                                <i class="bi bi-broadcast me-1"></i>Sinkron Real-Time
                            </span>
                        </div>

                        <form id="formGaleriEditor" onsubmit="saveGaleriEditorData(event)" enctype="multipart/form-data">
                            <input type="hidden" id="editGaleriId" value="">
                            <div class="row g-3 align-items-stretch">
                                <!-- Kolom Kiri: Live Preview Kartu + Upload/Picker Foto -->
                                <div class="col-lg-4">
                                    <div class="bento-card p-4 h-100 d-flex flex-column justify-content-between">
                                        <div>
                                            <div class="d-flex align-items-center justify-content-between mb-3">
                                                <span class="text-uppercase fw-bold text-muted" style="font-size: 10.5px; letter-spacing: 0.7px;">Live Preview Kartu</span>
                                                <span class="badge bg-light text-secondary border font-mono-num" style="font-size: 10px;">/descan #galeri</span>
                                            </div>

                                            <div class="border rounded-4 overflow-hidden bg-white shadow-sm">
                                                <div class="position-relative" style="aspect-ratio: 16/9; background: #0f172a;">
                                                    <img id="galeriPreviewImg" src="/images/desa-cantik-hero.jpg" alt="Preview Foto Galeri" class="w-100 h-100 object-fit-cover" onerror="this.src='/images/desa-cantik-hero.jpg'">
                                                    <div class="position-absolute top-0 start-0 end-0 p-2.5 d-flex align-items-center justify-content-between gap-2">
                                                        <span class="badge bg-dark bg-opacity-75 text-white rounded-pill text-truncate" style="font-size: 10px; max-width: 55%;" id="galeriPreviewDesa">Desa Kamisi</span>
                                                        <span class="badge bg-success text-white rounded-pill fw-bold text-truncate" style="font-size: 9.5px; max-width: 42%;" id="galeriPreviewBadge">Pembinaan BPS</span>
                                                    </div>
                                                </div>
                                                <div class="p-3">
                                                    <div class="text-uppercase fw-bold text-success mb-1" style="font-size: 10px;" id="galeriPreviewCat">Pembinaan BPS</div>
                                                    <div class="fw-bold text-dark text-truncate" style="font-size: 13px;" id="galeriPreviewTitle">Judul Foto Dokumentasi</div>
                                                    <div class="text-muted mt-1" style="font-size: 11px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;" id="galeriPreviewDesc">Deskripsi singkat kegiatan atau potensi desa...</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-3 pt-3 border-top">
                                            <input type="file" id="editGaleriImgFile" accept="image/jpeg,image/png,image/webp" onchange="previewGaleriPhotoFile(this)" class="d-none">
                                            <label for="editGaleriImgFile" class="btn btn-sm btn-outline-success w-100 rounded-pill fw-bold py-2 d-flex align-items-center justify-content-center gap-2 mb-2" style="cursor: pointer;">
                                                <i class="bi bi-cloud-arrow-up-fill"></i>
                                                <span>Upload Foto Baru (Max 4 MB)</span>
                                            </label>
                                            <div class="text-center text-muted font-mono-num mb-2 text-truncate" style="font-size: 10.5px;" id="editGaleriFileLabel">Belum ada berkas foto dipilih</div>

                                            <div class="mb-2">
                                                <select id="editGaleriImgPicker" onchange="selectGaleriPickerPhoto(this.value)" class="form-select form-select-sm rounded-pill">
                                                    <option value="">Atau pilih foto aset server...</option>
                                                    @foreach(($descanGaleriImagePicker ?? []) as $imgPath)
                                                        <option value="{{ $imgPath }}">{{ ltrim(str_replace('/images/', '', $imgPath), '/') }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <label class="form-label fw-semibold mb-1" style="font-size: 11px;">Atau Path / URL Gambar Manual</label>
                                            <input type="text" id="editGaleriImgUrl" oninput="updateGaleriLivePreview()" class="form-control form-control-sm font-mono-num" placeholder="https://... atau /images/descan/galeri/...">
                                        </div>
                                    </div>
                                </div>

                                <!-- Kolom Kanan: Form Detail Galeri -->
                                <div class="col-lg-8">
                                    <div class="bento-card p-4 h-100 d-flex flex-column justify-content-between">
                                        <div class="small">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Judul Foto Dokumentasi <span class="text-danger">*</span></label>
                                                <input type="text" id="editGaleriTitle" oninput="updateGaleriLivePreview()" required maxlength="160" class="form-control fw-bold" placeholder="Contoh: Bimbingan Teknis Agen Statistik Desa Kamisi">
                                            </div>

                                            <div class="row g-3 mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">Kategori Galeri <span class="text-danger">*</span></label>
                                                    <select id="editGaleriCat" onchange="onGaleriCategoryChange()" class="form-select fw-bold" required>
                                                        <option value="pembinaan">Pembinaan BPS</option>
                                                        <option value="potensi">Potensi &amp; Kakao</option>
                                                        <option value="bahari">Pesona Bahari &amp; Alam</option>
                                                        <option value="pelayanan">Pelayanan Desa</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">Label Badge Kartu</label>
                                                    <input type="text" id="editGaleriBadge" oninput="updateGaleriLivePreview()" maxlength="60" class="form-control" placeholder="Contoh: Pembinaan BPS / Potensi Kakao">
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Desa / Kecamatan / Lokasi <span class="text-danger">*</span></label>
                                                <input type="text" id="editGaleriDesa" list="descanDesaPresets" oninput="updateGaleriLivePreview()" required maxlength="100" class="form-control fw-semibold" placeholder="Contoh: Desa Kamisi atau Kec. Kodeoha">
                                                <datalist id="descanDesaPresets">
                                                    <option value="Desa Kamisi"></option>
                                                    <option value="Desa Koroha"></option>
                                                    <option value="Kel. Mala-Mala"></option>
                                                    <option value="Desa Lapolu"></option>
                                                    <option value="Desa Tanggeawo"></option>
                                                    <option value="Desa Mattiro Bulu"></option>
                                                    <option value="Kec. Kodeoha"></option>
                                                    <option value="Kec. Tiwu"></option>
                                                    <option value="Kab. Kolaka Utara"></option>
                                                </datalist>
                                            </div>

                                            <div class="mb-2">
                                                <label class="form-label fw-bold">Deskripsi Singkat <span class="text-danger">*</span></label>
                                                <textarea id="editGaleriDesc" oninput="updateGaleriLivePreview()" rows="4" required maxlength="600" class="form-control" placeholder="Tuliskan penjelasan ringkas mengenai kegiatan pembinaan, potensi desa, atau pelayanan pada foto ini..."></textarea>
                                            </div>
                                        </div>

                                        <div class="pt-3 mt-4 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                                            <small class="text-muted">Pastikan judul, lokasi, dan foto sudah sesuai sebelum menyimpan.</small>
                                            <div class="d-flex align-items-center gap-2">
                                                <button type="button" onclick="closeGaleriEditor()" class="btn btn-sm btn-light border rounded-pill px-3.5 py-1.5 fw-semibold">Batal</button>
                                                <button type="submit" id="btnSaveGaleriEditor" class="btn btn-sm btn-emerald rounded-pill px-4 py-1.5 fw-bold">
                                                    <i class="bi bi-check2-circle me-1"></i>Simpan Foto Galeri
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    </div>
                </div>
            @endif

            <!-- =================================================================
                 TAB 4: PEMETAAN SPASIAL WEBGIS
                 ================================================================= -->
            <div id="tabContentSpatial" style="display: none;">
                <div class="bento-card p-4">
                    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 pb-3 mb-4 border-bottom">
                        <div>
                            <h5 class="fw-bold mb-1">Manajemen Koordinat Geospasial WebGIS</h5>
                            <small class="text-muted">Kelola titik koordinat Latitude dan Longitude untuk <span id="spatialKecCountSubtitle">{{ count($kecamatanList) }}</span> Kantor Kecamatan dan {{ count($flatDesaList) }} Desa</small>
                        </div>
                        <a href="/portal#sectionPeta" target="_blank" class="btn btn-sm btn-emerald rounded-pill px-3 py-1.5 d-flex align-items-center gap-1.5 align-self-start">
                            <i class="bi bi-map"></i>
                            <span>Buka Peta Interaktif</span>
                        </a>
                    </div>

                    <div class="row g-3">
                        <div class="col-lg-4">
                            <div class="card bg-light border rounded-3 p-3">
                                <h6 class="fw-bold small text-uppercase mb-2" style="font-size: 11px;">Bounding Box Kolaka Utara</h6>
                                <ul class="list-unstyled small mb-0 text-muted lh-lg" style="font-size: 11px;">
                                    <li>• Latitude: <code class="font-mono-num bg-white px-1 py-0.5 rounded border">-2.80 s.d. -3.65</code></li>
                                    <li>• Longitude: <code class="font-mono-num bg-white px-1 py-0.5 rounded border">120.70 s.d. 121.25</code></li>
                                    <li>• Sistem Koordinat: WGS84 (EPSG:4326)</li>
                                    <li>• Peta Dasar: CartoDB Positron / OSM</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-8">
                            <div class="table-responsive border rounded-3" style="max-height: 440px;">
                                <table class="table table-hover align-middle table-sm mb-0" id="tableSpatialKecamatan">
                                    <thead class="table-light sticky-top small fw-bold text-uppercase" style="font-size: 11px;">
                                        <tr>
                                            <th>WILAYAH KECAMATAN</th>
                                            <th>LATITUDE</th>
                                            <th>LONGITUDE</th>
                                            <th class="text-center">STATUS PETA</th>
                                            @if(!$admin->isOperatorDesa())
                                                <th class="text-center">AKSI</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody class="small" style="font-size: 11px;" id="tbodySpatialKecamatan">
                                        @foreach($kecamatanList as $k)
                                            <tr class="kec-spatial-row" data-nama="{{ strtolower($k['nama'] ?? '') }}" data-kec-json='@json($k)'>
                                                <td class="fw-bold text-dark">{{ $k['nama'] }}</td>
                                                <td class="font-mono-num text-muted">{{ $k['lat'] }}</td>
                                                <td class="font-mono-num text-muted">{{ $k['lng'] }}</td>
                                                <td class="text-center">
                                                    <span class="badge bg-success-subtle text-success rounded-pill">Aktif di Peta</span>
                                                </td>
                                                @if(!$admin->isOperatorDesa())
                                                    <td class="text-center">
                                                        <button type="button" onclick="editKecamatanFromRow(this)" class="btn btn-sm btn-light border text-muted px-2 py-0 rounded-pill" style="font-size: 10.5px;" title="Edit Nama & Koordinat Kecamatan">
                                                            <i class="bi bi-pencil me-1"></i>Edit
                                                        </button>
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- =================================================================
                 TAB 5: KELOLA PENGGUNA & OPERATOR DESA
                 ================================================================= -->
            <div id="tabContentUsers" style="display: none;">
                <div class="bento-card p-4">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 pb-3 mb-3 border-bottom">
                        <div>
                            <h5 class="fw-bold mb-1">Manajemen Pengguna & Akun Operator Desa</h5>
                            <small class="text-muted">Kelola akun staf administrator BPS dan akun operator masing-masing 133 Desa/Kelurahan</small>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" onclick="openNewUserModal()" class="btn btn-sm btn-emerald rounded-pill px-3 py-1.5 d-flex align-items-center gap-1.5 shadow-2xs">
                                <i class="bi bi-person-plus-fill"></i>
                                <span>Tambah Akun Baru</span>
                            </button>
                            <a href="/admin/users/export-csv" class="btn btn-sm btn-light border rounded-pill px-3 py-1.5 d-flex align-items-center gap-1.5" title="Unduh CSV seluruh akun">
                                <i class="bi bi-download text-success"></i>
                                <span>Ekspor CSV Akun</span>
                            </a>
                        </div>
                    </div>

                    <!-- Filter & Search Bar Pengguna -->
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2.5 mb-3 bg-light p-2.5 rounded-3 border">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <div class="input-group input-group-sm" style="width: 220px;">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                                <input type="text" id="inputSearchUser" onkeyup="filterUserTable()" placeholder="Cari nama, email, desa..." class="form-control border-start-0 ps-0 bg-white">
                            </div>
                            <select id="selectFilterUserRole" onchange="filterUserTable()" class="form-select form-select-sm" style="width: auto;">
                                <option value="">Semua Peran ({{ $users->count() }})</option>
                                <option value="admin">Administrator BPS ({{ $users->where('role', 'admin')->count() }})</option>
                                <option value="operator_desa">Operator Desa ({{ $users->where('role', 'operator_desa')->count() }})</option>
                            </select>
                            <select id="selectFilterUserKecamatan" onchange="filterUserTable()" class="form-select form-select-sm" style="width: auto;">
                                <option value="">Semua Kecamatan</option>
                                @foreach($kecamatanList as $k)
                                    <option value="{{ strtoupper($k['nama']) }}">{{ $k['nama'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <small class="text-muted fw-bold" id="userCountSummary" style="font-size: 11px;">
                            Total: {{ $users->count() }} Pengguna Terdaftar
                        </small>
                    </div>

                    <!-- Table Pengguna -->
                    <div class="table-responsive border rounded-3">
                        <table class="table table-hover align-middle table-sm mb-0">
                            <thead class="table-light small fw-bold text-uppercase" style="font-size: 11px;">
                                <tr>
                                    <th class="py-2.5 px-3">#</th>
                                    <th class="py-2.5">NAMA LENGKAP / OPERATOR</th>
                                    <th class="py-2.5">EMAIL / USERNAME LOGIN</th>
                                    <th class="py-2.5">PERAN (ROLE)</th>
                                    <th class="py-2.5">WILAYAH PENUGASAN</th>
                                    <th class="py-2.5">KONTAK / HP</th>
                                    <th class="py-2.5 text-center">STATUS</th>
                                    <th class="py-2.5 text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="small" style="font-size: 11px;">
                                @foreach($users as $idx => $u)
                                    <tr class="user-row" 
                                        data-name="{{ strtolower($u->name) }}" 
                                        data-email="{{ strtolower($u->email) }}" 
                                        data-role="{{ $u->role }}" 
                                        data-kec="{{ strtoupper($u->kecamatan ?? '') }}" 
                                        data-desa="{{ strtolower($u->desa ?? '') }}">
                                        <td class="px-3 text-muted font-mono-num">{{ $idx + 1 }}</td>
                                        <td class="fw-bold text-dark">{{ $u->name }}</td>
                                        <td class="text-success font-mono-num">{{ $u->email }}</td>
                                        <td>
                                            @if($u->role === 'admin')
                                                <span class="badge bg-success text-white rounded-pill px-2.5 py-1">
                                                    <i class="bi bi-shield-lock-fill me-1"></i>Admin BPS
                                                </span>
                                            @else
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2.5 py-1">
                                                    <i class="bi bi-house-door-fill me-1"></i>Operator Desa
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($u->role === 'admin')
                                                <span class="text-muted fst-italic">Seluruh Kab. Kolaka Utara</span>
                                            @else
                                                <strong class="text-dark">Desa {{ $u->desa }}</strong><br>
                                                <span class="text-muted" style="font-size: 10px;">Kec. {{ $u->kecamatan }}</span>
                                            @endif
                                        </td>
                                        <td class="font-mono-num text-muted">{{ $u->phone ?? '-' }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-success-subtle text-success rounded-pill">Aktif</span>
                                        </td>
                                        <td class="text-center">
                                            @if($u->id !== $admin->id)
                                                <form method="POST" action="/admin/users/{{ $u->id }}" onsubmit="return confirmAdminFormSubmit(event, this, { title: 'Hapus Akun Pengguna?', message: 'Akun pengguna ini akan dihapus secara permanen dan tidak dapat dipulihkan.', confirmText: 'Ya, Hapus', variant: 'danger', icon: 'bi-trash3' });" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger p-1 border-0" title="Hapus Pengguna">
                                                        <i class="bi bi-trash3"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-muted small fw-bold">(Akun Anda)</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- =========================================================================
                 TAB: VIDEO MICROLEARNING
                 ========================================================================= -->
            <div id="tabContentVideo" style="display: none;">
                
                <!-- 1. Header Card -->
                <div class="bento-card p-4 mb-4 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; background: #ecfdf5; border: 1.5px solid #a7f3d0;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polygon points="10 8 16 12 10 16 10 8" fill="#059669"></polygon>
                            </svg>
                        </div>
                        <div>
                            <h4 class="fw-black text-dark mb-0 tracking-tight" style="font-weight: 800;">Video Microlearning</h4>
                            <p class="text-muted small mb-0 mt-0.5">Video edukasi microlearning Desa Cantik BPS Kolaka Utara</p>
                        </div>
                    </div>
                    <div>
                        <button type="button" onclick="switchAdminTab('overview')" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5 shadow-xs" style="font-size: 12px;">
                            <i class="bi bi-arrow-left"></i>
                            <span>Kembali ke Dashboard</span>
                        </button>
                    </div>
                </div>

                <!-- 2. Konten Utama: 2 Kolom (Video Player + Playlist Materi) -->
                <div class="row g-4 align-items-start">
                    
                    <!-- Kolom Kiri (col-lg-8): Video Player + CTA + Poin Penting -->
                    <div class="col-lg-8">
                        <div class="bento-card p-4 mb-4" style="border: 2px solid #a7f3d0;">
                            <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap mb-2">
                                <span class="badge rounded-3 px-2.5 py-1 text-white fw-black" style="background: #047857; font-size: 11px; letter-spacing: 0.5px;">
                                    [2. TONTON VIDEO MICROLEARNING]
                                </span>
                                <span id="adminVideoDurationBadge" class="badge rounded-pill fw-bold" style="background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; font-size: 11px; padding: 4px 10px;">
                                    Durasi: 4 Menit
                                </span>
                            </div>

                            <h4 id="adminVideoTitle" class="fw-black text-dark mt-2 mb-1" style="font-weight: 800; font-size: 18px;">
                                Profil &amp; Pengenalan Desa Cantik
                            </h4>
                            <p id="adminVideoSubtitle" class="text-muted small mb-3">
                                Materi Seri 1 • Video Edukasi Desa Cantik BPS Kolaka Utara
                            </p>

                            <div class="position-relative w-100 rounded-3 overflow-hidden bg-black shadow-sm mb-3" style="aspect-ratio: 16/9;">
                                <iframe id="adminMainVideoIframe" class="w-100 h-100 border-0" src="https://www.youtube.com/embed/RXV4X0cOIA0?enablejsapi=1&rel=0" title="Video Edukasi Desa Cantik BPS" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                <div id="adminVideoPlayOverlay" onclick="playAdminMicrolearningVideo(true)" class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center cursor-pointer transition" style="background: rgba(10, 20, 25, 0.45); z-index: 10; cursor: pointer;">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white shadow-lg transition" style="width: 58px; height: 58px; background: #059669; font-size: 22px; padding-left: 4px;">
                                        ▶
                                    </div>
                                    <span class="text-white fw-bold mt-2 small shadow-sm" style="letter-spacing: 0.3px;">Klik untuk Putar Video</span>
                                </div>
                            </div>

                            <div class="pt-1">
                                <button type="button" onclick="completeAdminVideoAndNext()" class="btn btn-emerald w-100 py-2.5 rounded-3 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2 mb-3" style="font-size: 13.5px;">
                                    <span>Tandai Selesai &amp; Lanjut Seri Berikutnya →</span>
                                </button>

                                <div class="d-flex align-items-center justify-content-between pt-2 border-top text-muted small flex-wrap gap-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded-circle" style="width: 8px; height: 8px; background: #10b981;"></span>
                                        <span class="fw-semibold text-secondary">Kurikulum: BPS Kolaka Utara</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-3">
                                        <button type="button" onclick="playAdminMicrolearningVideo(true)" class="btn btn-link p-0 text-decoration-none text-success fw-bold small d-flex align-items-center gap-1">
                                            <i class="bi bi-play-circle-fill"></i>
                                            <span>Putar Ulang</span>
                                        </button>
                                        <button type="button" onclick="toggleAdminVideoFullscreen()" class="btn btn-link p-0 text-decoration-none text-primary fw-bold small d-flex align-items-center gap-1">
                                            <span>⛶</span>
                                            <span>Full Layar</span>
                                        </button>
                                        <button type="button" onclick="toggleAdminVideoSound()" class="btn btn-link p-0 text-decoration-none text-success fw-bold small d-flex align-items-center gap-1">
                                            <span id="adminIconVideoSound">🔊</span>
                                            <span id="adminTextVideoSound">Suara Aktif</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bento-card p-4">
                            <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="rounded-2 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; background: #ecfdf5; border: 1px solid #a7f3d0; font-size: 14px;">💡</span>
                                    <h6 class="fw-black text-uppercase text-dark mb-0" style="letter-spacing: 0.5px; font-size: 12.5px;">Poin Penting Pembelajaran</h6>
                                </div>
                                <span class="badge bg-light text-secondary border px-2 py-1" style="font-size: 10px;">Standar Satu Data Indonesia</span>
                            </div>
                            <div id="adminVideoLearningPointsContainer" class="row g-3">
                                <div class="col-sm-6">
                                    <div class="p-3 rounded-3 bg-light border h-100 d-flex align-items-start gap-2.5">
                                        <span class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-success flex-shrink-0" style="width: 22px; height: 22px; background: #dcfce7; font-size: 11px;">1</span>
                                        <div class="small leading-snug">
                                            <strong class="text-dark d-block mb-1">Prinsip Satu Data Indonesia (SDI)</strong>
                                            <span class="text-muted">Memahami standar data, metadata baku, serta kode referensi statistik desa yang interoperabel.</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-3 rounded-3 bg-light border h-100 d-flex align-items-start gap-2.5">
                                        <span class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-success flex-shrink-0" style="width: 22px; height: 22px; background: #dcfce7; font-size: 11px;">2</span>
                                        <div class="small leading-snug">
                                            <strong class="text-dark d-block mb-1">Peran Agen Statistik Desa</strong>
                                            <span class="text-muted">Aparatur desa bertindak sebagai garda terdepan pengumpul, verifikator, dan pembina basis data monografi.</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-3 rounded-3 bg-light border h-100 d-flex align-items-start gap-2.5">
                                        <span class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-success flex-shrink-0" style="width: 22px; height: 22px; background: #dcfce7; font-size: 11px;">3</span>
                                        <div class="small leading-snug">
                                            <strong class="text-dark d-block mb-1">Validasi &amp; Konsistensi PODES</strong>
                                            <span class="text-muted">Menjaga ketelitian pendataan lapangan guna menghindari anomali data fasilitas desa dan kependudukan.</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-3 rounded-3 bg-light border h-100 d-flex align-items-start gap-2.5">
                                        <span class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-success flex-shrink-0" style="width: 22px; height: 22px; background: #dcfce7; font-size: 11px;">4</span>
                                        <div class="small leading-snug">
                                            <strong class="text-dark d-block mb-1">Pemanfaatan Data Sektoral</strong>
                                            <span class="text-muted">Transformasi data statistik menjadi infografis potensi desa dan acuan penentuan kebijakan APBDes.</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan (col-lg-4): Daftar Materi Video (Playlist) -->
                    <div class="col-lg-4">
                        <div class="bento-card p-4 mb-4">
                            <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom">
                                <div>
                                    <h6 class="fw-black text-dark mb-0 d-flex align-items-center gap-1.5" style="font-size: 13.5px;">
                                        <i class="bi bi-collection-play-fill text-success"></i>
                                        <span>Daftar Materi Video (Playlist)</span>
                                    </h6>
                                    <small class="text-muted" style="font-size: 11px;">4 Seri Modul Desa Cantik</small>
                                </div>
                                <span class="badge rounded-pill fw-bold" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 10px;">
                                    4 Seri
                                </span>
                            </div>

                            <div id="adminVideoPlaylistList" class="d-flex flex-column gap-2 mb-3">
                                <!-- Populated dynamically by renderAdminPlaylistUI() -->
                            </div>

                            <div class="pt-3 border-top">
                                <div class="d-flex align-items-center justify-content-between small fw-bold text-secondary mb-1.5" style="font-size: 11px;">
                                    <span>Progres Seri Video:</span>
                                    <span id="adminPlaylistProgressLabel" class="text-success">1 dari 4 Selesai (25%)</span>
                                </div>
                                <div class="progress" style="height: 8px; border-radius: 9999px; background-color: #f1f5f9;">
                                    <div id="adminPlaylistProgressBar" class="progress-bar" role="progressbar" style="width: 25%; background: linear-gradient(135deg, #059669 0%, #047857 100%); border-radius: 9999px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>

                        <div class="p-3 rounded-3 shadow-xs" style="background: linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 100%); border: 1px solid #a7f3d0;">
                            <div class="d-flex align-items-center gap-2 fw-black text-dark mb-1.5" style="font-size: 12.5px;">
                                <span class="rounded-2 d-flex align-items-center justify-content-center text-white fw-bold" style="width: 22px; height: 22px; background: #059669; font-size: 11px;">★</span>
                                <span style="color: #064e3b;">Syarat Kelulusan Agen Statistik</span>
                            </div>
                            <p class="small mb-0" style="font-size: 11.5px; line-height: 1.5; color: #065f46 !important;">
                                Selesaikan menonton seri video microlearning ini untuk membuka evaluasi <strong>Post-Test</strong>. Nilai minimal kelulusan sertifikasi adalah <strong>70 / 100</strong>.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </main>
    </div>

    <!-- =========================================================================
         BOOTSTRAP MODAL: SINKRONISASI 11 SPREADSHEET PODES
         ========================================================================= -->
    <div class="modal fade" id="modalSyncSpreadsheet" tabindex="-1" aria-labelledby="modalSyncSpreadsheetLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header border-bottom py-3 px-4">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 bg-success bg-opacity-10 text-success p-2">
                            <i class="bi bi-file-earmark-spreadsheet fs-5"></i>
                        </div>
                        <div>
                            <h6 class="modal-title fw-bold" id="modalSyncSpreadsheetLabel">Sinkronisasi Spreadsheet PODES ({{ count($podesCatalog) }} File)</h6>
                            <small class="text-muted font-mono-num" style="font-size: 11px;">Folder master: storage/app/podes_raw/</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="small text-muted mb-3">
                        Sistem mendeteksi <strong>{{ count($podesCatalog) }} File Excel PODES 2025</strong> yang telah diekstrak. Tekan tombol di bawah untuk menyinkronkan ulang seluruh data tabel ke database.
                    </p>

                    <div class="border rounded-3 p-2 bg-light overflow-y-auto" style="max-height: 250px;">
                        @foreach($podesCatalog as $cat)
                            <div class="d-flex align-items-center justify-content-between p-2 bg-white rounded-3 border mb-1 small">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-file-earmark-excel-fill text-success fs-6"></i>
                                    <span class="fw-bold text-dark">{{ $cat['file'] }}</span>
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    <span class="badge bg-light text-muted border font-mono-num">{{ count($cat['tables'] ?? []) }} Tabel</span>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle font-mono-num">{{ count($cat['monitoring'] ?? []) }} Var</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer border-top py-2 px-4 d-flex justify-content-between align-items-center">
                    <button type="button" onclick="if (syncModal) syncModal.hide(); openUploadExcelModal();" class="btn btn-sm btn-light border border-success-subtle text-success fw-bold rounded-pill px-3 d-inline-flex align-items-center gap-1.5">
                        <i class="bi bi-file-earmark-arrow-up"></i>
                        <span>Masukkan File Excel</span>
                    </button>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-sm btn-light border rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                        <form method="POST" action="/admin/podes/sync">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-emerald rounded-pill px-4">
                                <i class="bi bi-arrow-repeat me-1"></i>Sinkronkan Ulang Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- =========================================================================
         BOOTSTRAP MODAL: MASUKKAN / PREVIEW & PILIH KOLOM EXCEL PODES (.xlsx)
         ========================================================================= -->
    <div class="modal fade" id="modalUploadExcel" tabindex="-1" aria-labelledby="modalUploadExcelLabel" aria-hidden="true">
        <div id="modalUploadExcelDialog" class="modal-dialog modal-dialog-centered modal-upload-excel-dialog">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-header border-bottom py-2.5 px-3 px-md-4">
                    <div class="d-flex align-items-center gap-2.5 min-w-0">
                        <div class="rounded-3 bg-success bg-opacity-10 text-success p-2 flex-shrink-0">
                            <i class="bi bi-file-earmark-spreadsheet fs-5"></i>
                        </div>
                        <div class="min-w-0">
                            <h6 class="modal-title fw-bold mb-0 text-truncate" id="modalUploadExcelLabel">Masukkan File Excel PODES (.xlsx)</h6>
                            <small class="text-muted font-mono-num d-none d-sm-block" style="font-size: 11px;">Baca isi dokumen Excel terlebih dahulu &rarr; Pilih kolom yang akan diinput ke data PODES</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-shrink-0 ms-2">
                        <button type="button" id="btnToggleUploadExcelFullscreen" onclick="toggleUploadExcelFullscreen()" class="btn btn-xs btn-light border rounded-pill px-2.5 py-1 fw-semibold d-none d-lg-inline-flex align-items-center gap-1" style="font-size: 11.5px;" title="Perbesar / Kecilkan Tampilan Modal">
                            <i class="bi bi-arrows-fullscreen"></i>
                            <span>Layar Penuh</span>
                        </button>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <form id="formUploadPodesExcel" method="POST" action="/admin/podes/upload-excel" enctype="multipart/form-data" onsubmit="submitImportSelectedExcelColumns(event)">
                    @csrf
                    <div class="modal-body p-3 px-md-4">
                        <div id="uploadExcelFeedback" class="alert d-none small py-2 px-3 rounded-3 mb-2" role="alert"></div>

                        <!-- STEP 1: Pilih File Excel -->
                        <div class="p-2.5 px-3 rounded-3 border bg-light mb-2.5">
                            <div class="row g-2 align-items-center">
                                <div class="col-md-8">
                                    <label for="podesExcelFileInput" class="form-label small fw-bold text-dark mb-1" style="font-size: 12px;">
                                        1. Pilih Dokumen Excel (.xlsx) <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" id="podesExcelFileInput" name="excel_file" accept=".xlsx,.xls" onchange="onExcelFileSelected(this)" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-4 d-flex align-items-end justify-content-md-end pt-md-3">
                                    <button type="button" id="btnPreviewUploadExcel" onclick="previewUploadedExcelFile()" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold w-100 w-md-auto d-inline-flex align-items-center justify-content-center gap-1.5">
                                        <i class="bi bi-eye"></i>
                                        <span>Baca &amp; Tampilkan Isi Excel</span>
                                    </button>
                                </div>
                            </div>
                            <div id="selectedExcelFileMeta" class="small text-muted mt-1.5 mb-0" style="font-size: 11.5px;">
                                Pilih file .xlsx untuk membaca isi sheet, kolom, dan keseluruhan datanya secara otomatis.
                            </div>
                            <div class="mt-2 pt-2 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <span class="text-muted fw-semibold" style="font-size: 11px;">
                                    <i class="bi bi-file-earmark-excel text-success me-1"></i>Template Tiap File (.xlsx):
                                </span>
                                <div class="d-flex flex-wrap align-items-center gap-1.5 flex-grow-1 justify-content-md-end">
                                    <select id="templatePodesModuleSelect" aria-label="Pilih Template File PODES" class="form-select form-select-sm rounded-3" style="max-width: 310px; font-size: 11.5px;">
                                        @foreach($podesCatalog as $catItem)
                                            <option value="{{ $catItem['file'] }}">{{ $catItem['file'] }} ({{ count($catItem['tables'] ?? []) }} sheet)</option>
                                        @endforeach
                                    </select>
                                    <button type="button" id="btnDownloadExcelTemplate" onclick="downloadPodesTemplate()" class="btn btn-sm btn-white border border-success-subtle rounded-pill px-2.5 py-1 text-success fw-bold d-inline-flex align-items-center gap-1 text-nowrap" style="font-size: 11.5px; background: #ffffff;">
                                        <i class="bi bi-download"></i>
                                        <span>Unduh Template</span>
                                    </button>
                                    @if(!$admin->isOperatorDesa() && !$admin->isAdminBps())
                                        <button type="button" id="btnOpenManageTemplatesFromUpload" onclick="openManagePodesTemplatesModal()" class="btn btn-sm btn-white border border-primary-subtle rounded-pill px-2.5 py-1 text-primary fw-bold d-inline-flex align-items-center gap-1 text-nowrap" style="font-size: 11.5px; background: #ffffff;" title="Upload / Ganti Template Excel Tiap File">
                                            <i class="bi bi-cloud-arrow-up"></i>
                                            <span>Upload / Atur Template</span>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- STEP 2: Preview Data & Pilih Kolom (Muncul setelah file berhasil dibaca) -->
                        <div id="excelPreviewWorkspace" class="d-none">
                            <!-- Target Mapping Controls -->
                            <div class="row g-2 mb-2.5 p-2 px-3 rounded-3 border bg-white shadow-2xs align-items-end">
                                <div class="col-6 col-md-3">
                                    <label for="previewExcelSheetSelect" class="form-label fw-bold text-dark mb-1" style="font-size: 11px;">
                                        Sheet Dokumen Excel
                                    </label>
                                    <select id="previewExcelSheetSelect" onchange="onPreviewSheetChanged(this.value)" class="form-select form-select-sm rounded-3"></select>
                                </div>
                                <div class="col-6 col-md-3">
                                    <label for="importKeyColSelect" class="form-label fw-bold text-dark mb-1" style="font-size: 11px;">
                                        Kolom Kunci (Nama Desa)
                                    </label>
                                    <select id="importKeyColSelect" onchange="renderExcelPreviewTable()" class="form-select form-select-sm rounded-3"></select>
                                </div>
                                <div class="col-6 col-md-3">
                                    <label for="importTargetModuleSelect" class="form-label fw-bold text-dark mb-1" style="font-size: 11px;">
                                        Target Klaster / Modul PODES
                                    </label>
                                    <select id="importTargetModuleSelect" onchange="onImportTargetModuleChanged()" class="form-select form-select-sm rounded-3"></select>
                                </div>
                                <div class="col-6 col-md-3">
                                    <label for="importTargetTableSelect" class="form-label fw-bold text-dark mb-1" style="font-size: 11px;">
                                        Target Sub-Tabel Tujuan
                                    </label>
                                    <select id="importTargetTableSelect" onchange="onImportTargetTableChanged()" class="form-select form-select-sm rounded-3"></select>
                                </div>
                            </div>

                            <!-- Toolbar Mode Tampilan untuk Layar Kecil -->
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <div class="btn-group btn-group-sm rounded-pill p-0.5 bg-light border" role="group" aria-label="Mode tampilan preview Excel">
                                    <button type="button" id="btnExcelLayoutSplit" onclick="setExcelPreviewLayoutMode('split')" class="btn btn-sm btn-emerald rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 11px;">
                                        <i class="bi bi-layout-split me-1"></i>Pisah
                                    </button>
                                    <button type="button" id="btnExcelLayoutTable" onclick="setExcelPreviewLayoutMode('table')" class="btn btn-sm btn-light border-0 rounded-pill px-2.5 py-1 fw-semibold text-secondary" style="font-size: 11px;">
                                        <i class="bi bi-table me-1"></i>Fokus Tabel (Lebar Penuh)
                                    </button>
                                    <button type="button" id="btnExcelLayoutCols" onclick="setExcelPreviewLayoutMode('cols')" class="btn btn-sm btn-light border-0 rounded-pill px-2.5 py-1 fw-semibold text-secondary" style="font-size: 11px;">
                                        <i class="bi bi-ui-checks me-1"></i>Pilih Kolom
                                    </button>
                                </div>
                                <small class="text-muted d-none d-sm-inline" style="font-size: 11px;">
                                    Tip layar kecil: klik <strong>Fokus Tabel</strong> atau <strong>Layar Penuh</strong> untuk memperluas tabel Excel.
                                </small>
                            </div>

                            <!-- Split Side-by-Side: Kiri Checklist Kolom, Kanan Preview Keseluruhan Data Excel -->
                            <div class="row g-2.5 align-items-stretch">
                                <!-- Kiri: Checklist Pilih Kolom -->
                                <div id="excelChecklistColumnPane" class="col-lg-4">
                                    <div class="p-2.5 px-3 rounded-3 border bg-white h-100 d-flex flex-column">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 pb-2 border-bottom">
                                            <div>
                                                <span class="fw-bold text-dark small">2. Pilih Kolom yang Mau Diinput</span>
                                                <span id="excelColumnsCountBadge" class="badge bg-success-subtle text-success border border-success-subtle rounded-pill ms-1" style="font-size: 10.5px;">0 dipilih</span>
                                            </div>
                                            <div class="d-flex align-items-center gap-1">
                                                <button type="button" onclick="toggleAllPreviewColumns(true)" class="btn btn-xs btn-light border rounded-pill px-2 py-0.5 fw-semibold" style="font-size: 11px;">Pilih Semua</button>
                                                <button type="button" onclick="toggleAllPreviewColumns(false)" class="btn btn-xs btn-light border rounded-pill px-2 py-0.5 fw-semibold" style="font-size: 11px;">Kosongkan</button>
                                            </div>
                                        </div>
                                        <div id="excelColumnsChecklist" class="row g-2 flex-grow-1 excel-pane-scroll" style="align-content: flex-start;"></div>
                                    </div>
                                </div>

                                <!-- Kanan: Preview Keseluruhan Isi Data Excel -->
                                <div id="excelPreviewTablePane" class="col-lg-8">
                                    <div class="rounded-3 border bg-white overflow-hidden h-100 d-flex flex-column">
                                        <div class="px-3 py-2 bg-light border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
                                            <div class="small fw-bold text-dark min-w-0">
                                                <i class="bi bi-table text-success me-1"></i>
                                                <span>3. Isi Keseluruhan Data Excel</span>
                                                <span id="excelPreviewTitleBadge" class="text-muted fw-normal ms-1 d-block d-sm-inline" style="font-size: 11px;"></span>
                                            </div>
                                            <div class="d-flex flex-wrap align-items-center gap-2">
                                                <input type="text" id="previewExcelRowSearch" oninput="renderExcelPreviewTable()" placeholder="Cari baris / nama desa..." class="form-control form-control-sm rounded-pill px-2.5 py-0.5" style="width: 170px; font-size: 11px;">
                                                <span id="excelPreviewRowsSummary" class="badge bg-white text-secondary border rounded-pill font-mono-num" style="font-size: 10.5px;">0 baris</span>
                                            </div>
                                        </div>
                                        <div class="table-responsive flex-grow-1 excel-pane-scroll">
                                            <table class="table table-sm table-bordered table-hover align-middle mb-0" style="font-size: 11.5px;">
                                                <thead id="excelPreviewTableHead" class="table-light sticky-top"></thead>
                                                <tbody id="excelPreviewTableBody"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top py-2.5 px-3 px-md-4 bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <small class="text-muted d-none d-sm-inline" style="font-size: 11px;">
                            <i class="bi bi-info-circle me-1"></i>Kolom berwarna hijau pada preview akan diinput sesuai nama desa.
                        </small>
                        <div class="d-flex align-items-center gap-2 ms-auto">
                            <button type="button" class="btn btn-sm btn-light border rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" id="btnSubmitUploadExcel" disabled class="btn btn-sm btn-emerald rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-1.5">
                                <i class="bi bi-check2-circle"></i>
                                <span>Input Kolom Terpilih</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- =========================================================================
         BOOTSTRAP MODAL: KELOLA & UPLOAD TEMPLATE TIAP FILE PODES (.xlsx)
         ========================================================================= -->
    <div class="modal fade" id="modalManagePodesTemplates" tabindex="-1" aria-labelledby="modalManagePodesTemplatesLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-header border-bottom py-3 px-4 bg-white">
                    <div class="d-flex align-items-center gap-2.5">
                        <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-2">
                            <i class="bi bi-folder-check fs-5"></i>
                        </div>
                        <div>
                            <h6 class="modal-title fw-bold mb-0" id="modalManagePodesTemplatesLabel">Kelola &amp; Upload Template Excel Tiap File PODES</h6>
                            <small class="text-muted" style="font-size: 11px;">Unggah template (.xlsx/.xls) khusus untuk masing-masing klaster/file agar siap diunduh operator.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3 p-md-4">
                    <div id="manageTemplatesFeedback" class="alert d-none small py-2 px-3 rounded-3 mb-3" role="alert"></div>

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div class="input-group input-group-sm" style="max-width: 320px;">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                            <input type="text" id="manageTemplatesSearchInput" oninput="renderManagePodesTemplatesTable()" placeholder="Cari nama file klaster..." class="form-control border-start-0">
                        </div>
                        <span id="manageTemplatesCustomBadge" class="badge bg-light text-secondary border rounded-pill px-3 py-1.5 font-mono-num" style="font-size: 11px;">
                            Memuat daftar file...
                        </span>
                    </div>

                    <div class="table-responsive border rounded-3">
                        <table class="table table-hover align-middle table-sm mb-0" style="font-size: 12px;">
                            <thead class="table-light text-uppercase text-secondary" style="font-size: 10.5px; letter-spacing: 0.04em;">
                                <tr>
                                    <th class="py-2.5 px-3 text-center" style="width: 48px;">No</th>
                                    <th class="py-2.5 px-3">File / Klaster PODES</th>
                                    <th class="py-2.5 px-3">Status Template Saat Ini</th>
                                    <th class="py-2.5 px-3 text-end" style="min-width: 280px;">Aksi Template</th>
                                </tr>
                            </thead>
                            <tbody id="manageTemplatesTableBody">
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Memuat daftar 12 file PODES...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer border-top py-2.5 px-4 bg-light d-flex justify-content-between align-items-center">
                    <small class="text-muted" style="font-size: 11px;">
                        <i class="bi bi-info-circle me-1"></i>Jika belum ada template khusus yang diunggah, sistem otomatis menyediakan template bawaan dari master skema tabel.
                    </small>
                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-3.5 fw-semibold" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- =========================================================================
         BOOTSTRAP MODAL: EDIT PROFIL DESA
         ========================================================================= -->
    <div class="modal fade" id="modalEditDesa" tabindex="-1" aria-labelledby="modalEditDesaTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-header border-bottom py-3 px-4 bg-white">
                    <div class="d-flex align-items-center gap-2.5">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-success-subtle text-success" style="width: 34px; height: 34px;">
                            <i class="bi bi-houses-fill fs-6"></i>
                        </span>
                        <div>
                            <h6 class="modal-title fw-bold mb-0 text-dark" id="modalEditDesaTitle">Tambah Desa Baru</h6>
                            <small class="text-muted" style="font-size: 11px;">Tambahkan desa/kelurahan baru ke daftar wilayah. Data PODES diisi pada formulir di bawah.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form onsubmit="saveDesaModalData(event)">
                    <div class="modal-body p-4 small">
                        <div class="row g-3 mb-3">
                            <div class="col-md-7">
                                <label class="form-label fw-bold">Nama Desa / Kelurahan <span class="text-danger">*</span></label>
                                <input type="text" id="editModalNamaDesa" class="form-control bg-light fw-bold rounded-3" placeholder="Contoh: Desa Pitulua" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-bold">Kecamatan <span class="text-danger">*</span></label>
                                <select id="editModalNamaKec" class="form-select fw-bold rounded-3">
                                    @foreach($kecamatanList as $k)
                                        <option value="{{ $k['nama'] }}">{{ $k['nama'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Latitude <span class="text-muted fw-normal font-mono-num">(Lintang - Opsional)</span></label>
                                <input type="number" step="any" id="editModalLat" class="form-control font-mono-num rounded-3" placeholder="-3.5291">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Longitude <span class="text-muted fw-normal font-mono-num">(Bujur - Opsional)</span></label>
                                <input type="number" step="any" id="editModalLng" class="form-control font-mono-num rounded-3" placeholder="120.9855">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top bg-light py-3 px-4 d-flex justify-content-between">
                        <small class="text-muted">Perubahan otomatis tersinkron ke Portal Desa Madani.</small>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-sm btn-light border rounded-pill px-3.5 py-1.5 fw-semibold" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" id="btnSaveDesaModal" class="btn btn-sm btn-emerald rounded-pill px-4 py-1.5 fw-bold">
                                <i class="bi bi-check2-circle me-1"></i>Simpan Desa
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- =========================================================================
         BOOTSTRAP MODAL: TAMBAH ADMIN BARU
         ========================================================================= -->
    <div class="modal fade" id="modalNewUser" tabindex="-1" aria-labelledby="modalNewUserLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header border-bottom py-3 px-4">
                    <h6 class="modal-title fw-bold" id="modalNewUserLabel">Tambah Akun Administrator</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="/admin/users">
                    @csrf
                    <div class="modal-body p-4 small">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" name="name" required placeholder="Contoh: Rini Jamal" class="form-control form-control-sm fw-bold">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat Email BPS / Gmail</label>
                            <input type="email" name="email" required placeholder="nama@bps.go.id" class="form-control form-control-sm fw-bold">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kata Sandi (Password)</label>
                            <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter" class="form-control form-control-sm fw-bold">
                        </div>
                    </div>
                    <div class="modal-footer border-top py-2 px-4">
                        <button type="button" class="btn btn-sm btn-light border rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-emerald rounded-pill px-4">Simpan Pengguna</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5.3.3 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Chart.js 4 (Local with CDN Fallback) -->
    <script src="/vendor/chart.umd.min.js"></script>
    <script>
        if (typeof Chart === 'undefined') {
            document.write('<script src="https://cdn.jsdelivr.net/npm/chart.js"><\/script>');
        }
    </script>

    <!-- =========================================================================
         JAVASCRIPT LOGIC
         ========================================================================= -->
    <script>
        // Master Data Kecamatan & Desa
        const KECAMATAN_DATA = @json($kecamatanList);
        const FLAT_DESA_DATA = @json($flatDesaList);
        const PODES_CATALOG = @json($podesCatalog);
        let PORTAL_AGGREGATE_STATE = @json($portalAggregate);
        let DESCAN_GALERI_ITEMS = @json($descanGaleriList ?? []);
        const DESCAN_GALERI_CATEGORY_LABELS = {
            pembinaan: 'Pembinaan BPS',
            potensi: 'Potensi & Kakao',
            bahari: 'Pesona Bahari & Alam',
            pelayanan: 'Pelayanan Desa'
        };

        // State Workspace PODES
        let currentKec = 'LASUSUA';
        let currentDesa = '';
        let activePodesPeriod = @json($podesPeriode ?? config('podes.periode_label', 'PODES 2024-2025'));
        let currentModule = 'KETERANGAN UMUM DESA.xlsx';
        let currentTable = '1.1';
        let currentColumns = [];
        let currentDesaRow = null;
        let currentKecamatanRows = [];
        let currentAllRows = [];
        let currentWorkMode = 'form';
        let podesChartInstance = null;
        let chartCompareScope = 'desa';

        // 12 Subjek / Modul PODES (Selaras dengan Subjek pada Portal Data Publik)
        const MODULE_DEFS = [
            { id: 'KETERANGAN UMUM DESA.xlsx', name: '1. Keterangan Umum Desa', icon: 'bi-building' },
            { id: 'KEPENDUDUKAN.xlsx', name: '2. Kependudukan', icon: 'bi-people' },
            { id: 'PERUMAHAN DAN LINGKUNGAN_.xlsx', name: '3. Perumahan & Lingkungan', icon: 'bi-house-heart' },
            { id: 'PENDIDIKAN DAN KESEHATAN.xlsx', name: '4. Pendidikan & Kesehatan', icon: 'bi-mortarboard' },
            { id: 'ANGKUTAN, KOMUNIKASI, DAN INFORMASI.xlsx', name: '5. Angkutan, Komunikasi & Info', icon: 'bi-broadcast-pin' },
            { id: 'SARANA EKONOMI DAN INDUSTRI.xlsx', name: '6. Sarana Ekonomi & Industri', icon: 'bi-shop' },
            { id: 'KEUANGAN DAN ASET DESA 2025.xlsx', name: '7. Keuangan & Aset Desa', icon: 'bi-cash-coin' },
            { id: 'KETERANGAN PEMERINTAH DESA_KELURAHAN 2025.xlsx', name: '8. Pemerintahan Desa', icon: 'bi-award' },
            { id: 'BENCANA ALAM DAN GANGGUAN KEAMANAN.xlsx', name: '9. Bencana Alam & Keamanan', icon: 'bi-shield-exclamation' },
            { id: 'INFRASTRUKTUR PENDIDIKAN.xlsx', name: '10. Infrastruktur Pendidikan', icon: 'bi-backpack' },
            { id: 'INFRASTRUKTUR KESEHATAN.xlsx', name: '11. Infrastruktur Kesehatan', icon: 'bi-hospital' },
            { id: 'INFRASTRUKTUR EKONOMI.xlsx', name: '12. Infrastruktur Ekonomi', icon: 'bi-bank' }
        ];
        const PODES_MODULE_COMPLETENESS = @json($podesCompleteness['by_module'] ?? []);

        // Pemetaan Nama Deskriptif Sub-Tabel PODES (12 Klaster)
        const PODES_SUBTABLE_NAMES = {
            // Modul 1: Keterangan Umum Desa
            '1.1': 'Status Pemerintahan',
            '1.2': 'Kawasan Hutan',
            '1.3': 'Lokasi Terhadap Laut',
            '1.4': 'Sumber Penghasilan Utama',
            '1.5': 'Sub Sektor Pertanian',

            // Modul 2: Kependudukan
            'KEPENDUDUKAN.xlsx_2.1': 'Distribusi & Kepadatan Penduduk',
            'KEPENDUDUKAN.xlsx_2.2': 'Kelompok Umur & Jenis Kelamin',

            // Modul 3: Perumahan & Lingkungan
            'PERUMAHAN DAN LINGKUNGAN_.xlsx_2.1': 'Pengguna Listrik',
            'PERUMAHAN DAN LINGKUNGAN_.xlsx_2.2': 'Penerangan Jalan',
            '2.1': 'Pengguna Listrik',
            '2.2': 'Penerangan Jalan',
            '2.3': 'Bahan Bakar Memasak',
            '2.4': 'Pangkalan BBM / LPG',
            '2.5': 'Pencemaran Lingkungan',
            '2.6': 'Sumber Pencemaran',
            '2.7': 'Pelestarian Lingkungan',
            '2.8': 'Mitigasi Perubahan Iklim',

            // Modul 3: Pendidikan & Kesehatan
            '3.1': 'Sarana Pendidikan',
            '3.2': 'Sarana Kesehatan',
            '3.3': 'Kegiatan UKBM',

            // Modul 4: Angkutan & Komunikasi
            '4.1': 'Prasarana Transportasi',
            '4.2': 'Angkutan Umum',
            '4.3': 'Angkutan Online',
            '4.4': 'Permukaan Jalan Darat',
            '4.5': 'Menara BTS & Sinyal HP',
            '4.6': 'Sinyal Internet',
            '4.7': 'Pos & Sarana Komunikasi',

            // Modul 5: Sarana Ekonomi & Industri
            '5.1': 'Perdagangan & Akomodasi',
            '5.2': 'Pertokoan & Pasar',
            '5.3': 'Lembaga Perbankan',
            '5.4': 'Koperasi',
            '5.5': 'Fasilitas Kredit / KUR',
            '5.6': 'Industri Mikro & Kecil',
            '5.7': 'Produk Unggulan',

            // Modul 6: Keuangan & Aset Desa
            '6.1': 'Sistem Informasi Desa',
            '6.2': 'Siskeudes & Keuangan',
            '6.3': 'BUMDes & Badan Usaha',
            'Sambungan 6.3': 'Aset & Tanah Kas Desa',
            '6.4': 'Peraturan Desa',

            // Modul 7: Keterangan Pemerintah Desa
            '7.1': 'Aparatur Pemdes',
            '7.2': 'Gender Kades & Sekdes',
            '7.3': 'Kelompok Umur Kades',
            '7.4': 'Kelompok Umur Sekdes',
            '7.5': 'Pendidikan Kades',
            '7.6': 'Pendidikan Sekdes',

            // Modul 8: Bencana Alam & Keamanan
            '8.1': 'Mitigasi Bencana',
            '8.2': 'Kejadian Bencana Alam',
            '8.3': 'Aktivitas Emisi GRK',
            '8.4': 'Dampak Perubahan Iklim',
            '8.5': 'Perkelahian Massal',
            '8.6': 'Korban Perkelahian',
            '8.7': 'Inisiator Perdamaian',
            '8.8': 'Keamanan Lingkungan / Ronda',

            // Modul 9: Infrastruktur Pendidikan
            '9.1': 'SD / MI',
            '9.2': 'SMP / MTs',
            '9.3': 'SMA / MA',
            '9.4': 'SMK',
            '9.5': 'Perguruan Tinggi',

            // Modul 10: Infrastruktur Kesehatan
            '10.1': 'Rumah Sakit & Balai Kes.',
            '10.2': 'Puskesmas',
            '10.3': 'Klinik, Praktik & Apotek',

            // Modul 11: Infrastruktur Ekonomi
            '11.1': 'Pertokoan & Pasar',
            '11.2': 'Sarana Perdagangan',
            '11.3': 'Sarana Akomodasi',
            '11.4': 'Lembaga Perbankan'
        };

        function getPodesSubtableName(table) {
            if (!table) return '';
            const sheet = table.sheet || table;
            const subKey = (currentModule ? currentModule + '_' : '') + sheet;
            if (PODES_SUBTABLE_NAMES[subKey]) return PODES_SUBTABLE_NAMES[subKey];
            if (PODES_SUBTABLE_NAMES[sheet]) return PODES_SUBTABLE_NAMES[sheet];
            if (table.title) {
                let cleaned = table.title
                    .replace(/^Tabel\s+[0-9.]+\s*:\s*/i, '')
                    .replace(/^[0-9.]+\s*/i, '')
                    .replace(/^BANYAKNYA\s+(DESA\/KELURAHAN|KELOMPOK|SARANA|LEMBAGA|DESA)\s+(MENURUT|DENGAN)?\s*/i, '')
                    .replace(/\s+DI\s+KABUPATEN\s+KOLAKA\s+UTARA.*$/i, '')
                    .replace(/\s+MENURUT\s+DESA\/KELURAHAN.*$/i, '')
                    .trim();
                return cleaned.charAt(0).toUpperCase() + cleaned.slice(1);
            }
            return '';
        }

        const TAB_NAMES = {
            overview: 'Dashboard',
            podes: 'Input PODES',
            desa: 'Master Data Desa',
            kecamatan: 'Master Kecamatan (/portal/agregat)',
            aggregate: 'Ringkasan Agregat Portal',
            galeri: 'Atur Layout & Image',
            spatial: 'Pemetaan Spasial WebGIS',
            users: 'Kelola Pengguna',
            video: 'Video Microlearning BPS'
        };

        let syncModal = null;
        let uploadExcelModal = null;
        let managePodesTemplatesModal = null;
        let editDesaModal = null;
        let newUserModal = null;

        document.addEventListener('DOMContentLoaded', () => {
            syncModal = new bootstrap.Modal(document.getElementById('modalSyncSpreadsheet'));
            uploadExcelModal = new bootstrap.Modal(document.getElementById('modalUploadExcel'));
            const manageTplEl = document.getElementById('modalManagePodesTemplates');
            if (manageTplEl) managePodesTemplatesModal = new bootstrap.Modal(manageTplEl);
            editDesaModal = new bootstrap.Modal(document.getElementById('modalEditDesa'));
            newUserModal = new bootstrap.Modal(document.getElementById('modalNewUser'));

            initOverviewDashboard();
            initPodesWorkspace();

            // Auto-sinkronisasi Skor IPD dengan Status Kemandirian (Modal Desa & Kecamatan)
            const bindIpdSync = (inputId, selectId) => {
                const ipdEl = document.getElementById(inputId);
                if (!ipdEl) return;
                ipdEl.addEventListener('input', function() {
                    const score = parseFloat(this.value);
                    const statusSelect = document.getElementById(selectId);
                    if (!isNaN(score) && statusSelect) {
                        if (score >= 70.0) {
                            statusSelect.value = 'Mandiri';
                        } else if (score >= 50.0) {
                            statusSelect.value = 'Maju';
                        } else {
                            statusSelect.value = 'Berkembang';
                        }
                    }
                });
            };
            bindIpdSync('editKecIpd', 'editKecStatusIpd');

            // Auto-isi koordinat default kecamatan saat ganti kecamatan di mode input desa baru
            const kecSelect = document.getElementById('editModalNamaKec');
            if (kecSelect) {
                kecSelect.addEventListener('change', function() {
                    const namaDesaInput = document.getElementById('editModalNamaDesa');
                    const isNew = namaDesaInput && !namaDesaInput.readOnly;
                    if (isNew && Array.isArray(KECAMATAN_DATA)) {
                        const matched = KECAMATAN_DATA.find(k => k.nama.toLowerCase() === this.value.toLowerCase());
                        if (matched) {
                            if (matched.lat) document.getElementById('editModalLat').value = matched.lat;
                            if (matched.lng) document.getElementById('editModalLng').value = matched.lng;
                        }
                    }
                });
            }

            const tabParam = new URLSearchParams(window.location.search).get('tab');
            if (tabParam && Object.prototype.hasOwnProperty.call(TAB_NAMES, tabParam)) {
                switchAdminTab(tabParam);
            }
        });

        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (sidebar.classList.contains('show')) {
                sidebar.classList.remove('show');
                backdrop.style.display = 'none';
            } else {
                sidebar.classList.add('show');
                backdrop.style.display = 'block';
            }
        }

        function switchAdminTab(tab, keepKecEditorOpen = false) {
            window.scrollTo({ top: 0, behavior: 'instant' });
            const tabs = ['overview', 'podes', 'desa', 'kecamatan', 'aggregate', 'galeri', 'spatial', 'users', 'video'];
            tabs.forEach(t => {
                const content = document.getElementById('tabContent' + t.charAt(0).toUpperCase() + t.slice(1));
                const btn = document.getElementById('tabBtn' + t.charAt(0).toUpperCase() + t.slice(1));
                if (t === tab) {
                    if (content) content.style.display = 'block';
                    if (btn) {
                        btn.classList.add('active');
                        // Auto-expand parent dropdown group if closed
                        const parentGroup = btn.closest('.admin-nav-group');
                        if (parentGroup) {
                            const groupBody = parentGroup.querySelector('[id^="group-admin-"]');
                            const iconEl = parentGroup.querySelector('[id^="icon-group-admin-"]');
                            if (groupBody && groupBody.style.display === 'none') {
                                groupBody.style.display = 'block';
                                if (iconEl) iconEl.className = 'bi bi-chevron-down fs-8 text-white-50';
                            }
                        }
                    }
                } else {
                    if (content) content.style.display = 'none';
                    if (btn) btn.classList.remove('active');
                }
            });

            if (tab === 'kecamatan' && !keepKecEditorOpen) {
                closeKecamatanEditor();
            }
            if (tab === 'galeri' && !keepKecEditorOpen) {
                closeGaleriEditor();
            }

            const topbarTitle = document.getElementById('topbarActiveTabName');
            if (topbarTitle && TAB_NAMES[tab]) {
                topbarTitle.textContent = TAB_NAMES[tab];
            }

            const navGeneral = document.getElementById('navbarGeneralControls');
            if (navGeneral) {
                navGeneral.style.removeProperty('display');
            }

            if (tab === 'podes') {
                loadPodesTableData();
            } else if (tab === 'video') {
                if (typeof renderAdminPlaylistUI === 'function') renderAdminPlaylistUI();
            } else if (tab === 'aggregate') {
                if (typeof refreshPortalAggregateFromPodes === 'function') {
                    refreshPortalAggregateFromPodes(false);
                }
            } else if (tab === 'overview') {
                requestAnimationFrame(() => {
                    Object.values(overviewCharts).forEach(ch => {
                        if (ch && typeof ch.resize === 'function') {
                            ch.resize();
                        }
                    });
                });
            }

            if (window.innerWidth < 992) {
                const sidebar = document.getElementById('adminSidebar');
                const backdrop = document.getElementById('sidebarBackdrop');
                sidebar.classList.remove('show');
                backdrop.style.display = 'none';
            }
        }

        function toTitleCase(str) {
            if (!str) return '';
            let clean = str.replace(/^[0-9]+\.\s*/, '').trim();
            return clean.toLowerCase().replace(/\b\w/g, c => c.toUpperCase());
        }

        function initPodesWorkspace() {
            renderKlasterGrid();
            populateDesaSelect();
            renderSubTableDropdown();
            updateSidebarSummary();
            loadPodesTableData();
        }

        // Render 12 Klaster PODES Grid (6x2 Header Grid - Exact like Screenshot)
        function renderKlasterGrid() {
            const container = document.getElementById('klasterGridContainer');
            if (!container) return;

            let html = '';
            let filledCount = 0;

            MODULE_DEFS.forEach((mod) => {
                const cat = PODES_CATALOG.find(c => c.file === mod.id);
                const tables = cat ? cat.tables : [];
                const isActive = (mod.id === currentModule);
                const compInfo = PODES_MODULE_COMPLETENESS.find(m => m.module === mod.id);
                const tableCount = (compInfo && compInfo.table_count) ? compInfo.table_count : tables.length;
                const pct = compInfo ? Number(compInfo.pct || 0) : 0;

                if (pct > 0) filledCount++;

                const pctLabel = pct.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 1 });
                const statusText = pct >= 99.9
                    ? `✓ ${tableCount} tabel · 100%`
                    : `${tableCount} tabel · ${pctLabel}% terisi`;

                html += `
                    <div onclick="selectPodesModule('${mod.id}')" class="klaster-card-item ${isActive ? 'active' : ''}" title="${mod.name}">
                        <div class="klaster-title">${mod.name}</div>
                        <div class="klaster-status">${statusText}</div>
                    </div>
                `;
            });

            container.innerHTML = html;

            const summaryEl = document.getElementById('klasterFilledStatusSummary');
            if (summaryEl) {
                summaryEl.textContent = `Terisi ${filledCount} dari ${MODULE_DEFS.length} klaster`;
            }
        }

        // Render Sub-Table Select Dropdown (Exact like Screenshot)
        function renderSubTableDropdown() {
            const dropdown = document.getElementById('subTableSelectDropdown');
            const labelEl = document.getElementById('subTableDropdownLabel');
            if (!dropdown) return;

            const cat = PODES_CATALOG.find(c => c.file === currentModule);
            const tables = cat ? cat.tables : [];

            const currentTableIdx = tables.findIndex(t => t.sheet === currentTable);
            const displayIdx = currentTableIdx >= 0 ? currentTableIdx + 1 : 1;

            if (labelEl) {
                labelEl.textContent = `Pilih sub-tabel (${displayIdx} dari ${tables.length})`;
            }

            let html = '';
            tables.forEach(t => {
                const isSelected = (t.sheet === currentTable);
                const subKey = currentModule + '_' + t.sheet;
                const subName = PODES_SUBTABLE_NAMES[subKey] || PODES_SUBTABLE_NAMES[t.sheet] || getPodesSubtableName(t);
                const sheetPrefix = t.sheet.toString().startsWith('Sambungan')
                    ? t.sheet
                    : `Tabel ${t.sheet}`;
                const labelText = subName ? `${sheetPrefix}: ${subName}` : sheetPrefix;

                html += `<option value="${t.sheet}" ${isSelected ? 'selected' : ''}>${labelText}</option>`;
            });

            dropdown.innerHTML = html;
        }

        function onSubTableDropdownChange(tableSheet) {
            selectPodesTable(tableSheet);
        }

        function navigatePodesSubtable(direction) {
            const cat = PODES_CATALOG.find(c => c.file === currentModule);
            if (!cat || !cat.tables) return;
            const tables = cat.tables;
            const currentIdx = tables.findIndex(t => t.sheet === currentTable);
            if (currentIdx === -1) return;

            const newIdx = currentIdx + direction;
            if (newIdx >= 0 && newIdx < tables.length) {
                selectPodesTable(tables[newIdx].sheet);
            }
        }

        function updateSidebarSummary() {
            const desaEl = document.getElementById('summarySidebarDesa');
            const kecEl = document.getElementById('summarySidebarKec');
            if (desaEl) desaEl.textContent = toTitleCase(currentDesa) || 'Sulaho';
            if (kecEl) kecEl.textContent = toTitleCase(currentKec) || 'Lasusua';

            const warningEl = document.getElementById('summaryValidationWarningText');
            if (warningEl) {
                const cat = PODES_CATALOG.find(c => c.file === currentModule);
                const totalTables = cat ? cat.tables.length : 5;
                const unfilled = Math.max(1, Math.floor(totalTables / 2));
                warningEl.textContent = `${unfilled} tabel di klaster ini belum terisi`;
            }
        }

        function selectPodesModule(moduleId) {
            currentModule = moduleId;
            const cat = PODES_CATALOG.find(c => c.file === moduleId);
            if (cat && cat.tables.length > 0) {
                currentTable = cat.tables[0].sheet;
            }
            renderKlasterGrid();
            renderSubTableDropdown();
            updateSidebarSummary();
            loadPodesTableData();
        }

        function selectPodesTable(tableSheet) {
            currentTable = tableSheet;
            renderSubTableDropdown();
            loadPodesTableData();
        }

        function populateDesaSelect() {
            const kecSelect = document.getElementById('podesSelectKec');
            const desaSelect = document.getElementById('podesSelectDesa');
            if (!kecSelect || !desaSelect) return;

            currentKec = kecSelect.value;
            const kecObj = KECAMATAN_DATA.find(k => k.nama.toUpperCase() === currentKec);
            const desaList = kecObj ? (kecObj.desaList || kecObj.desa_list || []) : [];

            desaSelect.innerHTML = '';
            if (desaList.length > 0) {
                desaList.forEach((d, idx) => {
                    const opt = document.createElement('option');
                    opt.value = d.nama.toUpperCase();
                    opt.textContent = `${idx + 1}. ${d.nama}`;
                    desaSelect.appendChild(opt);
                });
                currentDesa = desaList[0].nama.toUpperCase();
            }

            updateActiveDesaBadge();
        }

        function onPodesKecChange() {
            populateDesaSelect();
            loadPodesTableData();
        }

        function onPodesDesaChange() {
            const desaSelect = document.getElementById('podesSelectDesa');
            if (desaSelect) {
                currentDesa = desaSelect.value;
                updateActiveDesaBadge();
                loadPodesTableData();
            }
        }

        function updateActiveDesaBadge() {
            const badge = document.getElementById('podesActiveDesaBadge');
            if (badge) {
                badge.innerHTML = `<span class="spinner-grow spinner-grow-sm text-success" style="width: 6px; height: 6px;"></span> <span>Desa ${toTitleCase(currentDesa)} (Kec. ${toTitleCase(currentKec)})</span>`;
            }
            const matrixKecTitle = document.getElementById('matrixKecTitle');
            if (matrixKecTitle) {
                matrixKecTitle.textContent = `Kec. ${toTitleCase(currentKec)}`;
            }
            updateSidebarSummary();
        }

        function navigatePodesDesa(direction) {
            const desaSelect = document.getElementById('podesSelectDesa');
            if (!desaSelect) return;

            let newIdx = desaSelect.selectedIndex + direction;
            if (newIdx >= 0 && newIdx < desaSelect.options.length) {
                desaSelect.selectedIndex = newIdx;
                currentDesa = desaSelect.value;
                updateActiveDesaBadge();
                loadPodesTableData();
            }
        }

        function switchWorkAreaMode(mode) {
            currentWorkMode = mode;
            ['form', 'matrix', 'chart', 'monitoring'].forEach(m => {
                const btn = document.getElementById('modeBtn' + m.charAt(0).toUpperCase() + m.slice(1));
                const panel = document.getElementById('panelWork' + m.charAt(0).toUpperCase() + m.slice(1));
                if (btn) {
                    if (m === mode) {
                        btn.className = 'mode-seg-btn active';
                    } else {
                        btn.className = 'mode-seg-btn';
                    }
                }
                if (panel) {
                    panel.style.display = (m === mode) ? 'block' : 'none';
                }
            });

            if (mode === 'chart') {
                renderPodesChart();
            }
        }

        // Clean values formatting (e.g., '1,0' or '1.0' to '1')
        function formatCleanValue(val) {
            if (val === null || val === undefined) return '0';
            val = String(val).trim();
            if (val === '-' || val === '−') return '0';
            if (val.endsWith('.0') || val.endsWith(',0')) {
                return val.slice(0, -2);
            }
            return val;
        }

        function markFormDirty() {
            const statusIndicator = document.getElementById('formSaveStatusIndicator');
            if (statusIndicator) {
                statusIndicator.innerHTML = `
                    <span class="rounded-circle bg-warning d-inline-block" style="width: 8px; height: 8px;"></span>
                    <span id="formSaveStatusText">Belum disimpan</span>
                `;
            }
        }

        // Load PODES Table Data via API
        async function loadPodesTableData() {
            const spinner = document.getElementById('formLoadingSpinner');
            const inputsContainer = document.getElementById('formInputsContainer');
            if (spinner) spinner.style.display = 'block';

            try {
                const url = `/admin/podes/table-data?module=${encodeURIComponent(currentModule)}&table=${encodeURIComponent(currentTable)}&kecamatan=${encodeURIComponent(currentKec)}&desa=${encodeURIComponent(currentDesa)}`;
                const res = await fetch(url);
                const data = await res.json();

                if (spinner) spinner.style.display = 'none';

                if (data.success) {
                    currentColumns = data.columns || [];
                    currentDesaRow = data.desa_row;
                    currentKecamatanRows = data.kecamatan_rows || [];
                    currentAllRows = data.all_rows || [];

                    // Update Table Header
                    document.getElementById('currentTableBadge').textContent = `Tabel ${data.table}`;
                    const cleanedModuleName = currentModule.replace(/[_.]/g, ' ').replace(/xlsx/i, '').trim();
                    document.getElementById('currentModuleBreadcrumb').textContent = toTitleCase(cleanedModuleName);
                    document.getElementById('currentTableTitle').textContent = data.title;

                    renderKlasterGrid();
                    renderSubTableDropdown();
                    updateSidebarSummary();
                    loadPodesSummaryFields(currentKec, currentDesa);
                    renderFormInputs(data.columns, data.desa_row);
                    renderMatrixTable(data.columns, data.kecamatan_rows);
                    renderMonitoringTable(data.monitoring);
                    if (currentWorkMode === 'chart') {
                        renderPodesChart();
                    }
                }
            } catch (err) {
                console.error(err);
                if (spinner) spinner.style.display = 'none';
            }
        }

        // Render Dynamic Form Inputs as Vertical List
        function renderFormInputs(columns, desaRow) {
            const container = document.getElementById('formInputsContainer');
            if (!container) return;

            const values = desaRow ? desaRow.values : {};
            if (!columns || columns.length === 0) {
                container.innerHTML = '<div class="list-group-item text-center text-muted py-4 small">Tidak ada kolom variabel pada sub-tabel ini.</div>';
                return;
            }

            let html = '';

            columns.forEach((col, idx) => {
                const rawVal = values[col.col] !== undefined ? values[col.col] : '0';
                const displayVal = formatCleanValue(rawVal);
                const isNumeric = !isNaN(displayVal.replace(',', '.')) && displayVal !== '';
                const isTotalCol = (col.label || '').toLowerCase().includes('jumlah') || (col.label || '').toLowerCase().includes('total');

                let subLabelText = `Kolom ${escapeHtml(col.col)}`;
                if (isTotalCol) {
                    const prevCols = columns.slice(0, idx).map(c => escapeHtml(c.col)).join(' + ');
                    subLabelText = `Kolom ${escapeHtml(col.col)} · otomatis ${prevCols || 'B + C + D'}`;
                }

                html += `
                    <div class="list-group-item px-3 py-2.5 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2.5 ${isTotalCol ? 'bg-light' : 'bg-white'}">
                        <div class="d-flex align-items-start align-items-sm-center gap-2.5 min-w-0 flex-grow-1">
                            <span class="badge rounded-2 font-mono-num fw-bold flex-shrink-0 ${isTotalCol ? 'bg-secondary-subtle text-secondary border border-secondary-subtle' : 'bg-success-subtle text-success border border-success-subtle'}" style="min-width: 34px; font-size: 11px; padding: 5px 6px;">
                                ${escapeHtml(col.col)}
                            </span>
                            <div class="min-w-0">
                                <label class="form-label fw-bold text-dark mb-0 d-block" style="font-size: 13px; line-height: 1.35;">
                                    ${escapeHtml(col.label)}
                                </label>
                                <div class="text-muted" style="font-size: 11px;">
                                    ${subLabelText}
                                </div>
                            </div>
                        </div>
                        <div class="flex-shrink-0" style="width: 220px; max-width: 100%;">
                            <input type="${isNumeric ? 'number' : 'text'}"
                                   name="col_${escapeHtml(col.col)}"
                                   data-col="${escapeHtml(col.col)}"
                                   value="${escapeHtml(displayVal)}"
                                   oninput="markFormDirty()"
                                   class="form-control form-control-sm podes-form-input rounded-3 py-2 px-3 fw-bold font-mono-num text-dark shadow-2xs ${isTotalCol ? 'bg-white border-secondary-subtle' : 'bg-white border-secondary-subtle'}"
                                   style="font-size: 13.5px;"
                                   placeholder="0">
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
        }

        // Render Matrix Table Se-Kecamatan (Modern High-Contrast Clean Table)
        function renderMatrixTable(columns, rows) {
            const head = document.getElementById('matrixTableHead');
            const body = document.getElementById('matrixTableBody');
            if (!head || !body) return;

            let headHtml = `
                <tr>
                    <th class="py-2.5 px-3.5 text-uppercase font-mono text-secondary" style="letter-spacing: 0.05em; font-size: 11px; font-weight: 700;">DESA / KELURAHAN</th>
                    ${columns.map(c => `<th class="py-2.5 px-3 text-center text-uppercase font-mono text-secondary" style="letter-spacing: 0.05em; font-size: 11px; font-weight: 700;">${c.label}</th>`).join('')}
                </tr>
            `;
            head.innerHTML = headHtml;

            let bodyHtml = '';
            rows.forEach(r => {
                const isCurrent = !r.is_total && r.desa && r.desa.toUpperCase() === currentDesa;
                const isKecTotal = r.is_total;
                const labelDesa = isKecTotal 
                    ? (r.desa && r.desa.trim() !== '' ? r.desa : '[TOTAL KECAMATAN]')
                    : r.desa;

                bodyHtml += `
                    <tr class="${isKecTotal ? 'matrix-row-total' : isCurrent ? 'matrix-row-active' : 'matrix-row-normal'}" 
                        style="cursor: ${isKecTotal ? 'default' : 'pointer'};" 
                        onclick="${!isKecTotal ? `selectDesaFromMatrix('${r.desa}')` : ''}">
                        <td class="px-3.5 py-2.5">
                            <div class="d-flex align-items-center gap-2">
                                ${isCurrent ? '<i class="bi bi-geo-alt-fill text-success" style="font-size: 12px;"></i>' : isKecTotal ? '<i class="bi bi-calculator-fill text-primary" style="font-size: 11px;"></i>' : '<i class="bi bi-dot text-muted fs-5 lh-1"></i>'}
                                <span class="${isKecTotal || isCurrent ? 'fw-bold' : 'fw-medium text-dark'}">${labelDesa}</span>
                                ${isCurrent ? '<span class="badge bg-success rounded-pill px-2 py-0.5 text-uppercase fw-bold" style="font-size: 9px; letter-spacing: 0.3px;">Terpilih</span>' : ''}
                            </div>
                        </td>
                        ${columns.map(c => `
                            <td class="font-mono-num text-center py-2.5 px-3 ${isKecTotal || isCurrent ? 'fw-bold' : 'text-slate-700'}">${formatCleanValue(r.values[c.col])}</td>
                        `).join('')}
                    </tr>
                `;
            });

            body.innerHTML = bodyHtml;
        }

        function selectDesaFromMatrix(desaName) {
            const desaSelect = document.getElementById('podesSelectDesa');
            if (desaSelect) {
                desaSelect.value = desaName.toUpperCase();
                currentDesa = desaName.toUpperCase();
                updateActiveDesaBadge();
                switchWorkAreaMode('form');
                loadPodesTableData();
            }
        }

        // Render Monitoring Table from original Sheet
        function renderMonitoringTable(monitoringItems) {
            const body = document.getElementById('monitoringTableBody');
            if (!body) return;

            if (!monitoringItems || monitoringItems.length === 0) {
                body.innerHTML = `<tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada catatan monitoring untuk tabel ini.</td></tr>`;
                return;
            }

            let html = '';
            monitoringItems.forEach((m, idx) => {
                html += `
                    <tr>
                        <td class="text-muted font-mono-num">${idx + 1}</td>
                        <td class="font-mono-num fw-bold text-dark">${m.tabel || currentTable}</td>
                        <td class="fw-bold">${m.variabel}</td>
                        <td class="text-muted">${m.sumber || 'PODES 2025'}</td>
                        <td>
                            <span class="badge ${m.status === 'Aman' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle'} rounded-pill">
                                ${m.status || 'Aman'}
                            </span>
                        </td>
                        <td class="text-muted">${m.keterangan || 'Data lengkap'}</td>
                        <td class="fw-bold text-warning-emphasis" style="font-size: 11px;">${m.prioritas || 'Tinggi'}</td>
                    </tr>
                `;
            });

            body.innerHTML = html;
        }

        // =====================================================================
        // VISUALISASI CHART PODES (ANTAR DESA & ANTAR KECAMATAN)
        // =====================================================================
        function setChartCompareScope(scope) {
            chartCompareScope = scope;
            const btnDesa = document.getElementById('scopeBtnDesa');
            const btnKec = document.getElementById('scopeBtnKecamatan');
            if (btnDesa && btnKec) {
                if (scope === 'desa') {
                    btnDesa.className = 'btn btn-sm btn-emerald rounded-pill px-2.5 py-1 fw-bold';
                    btnKec.className = 'btn btn-sm btn-light border-0 text-muted rounded-pill px-2.5 py-1 fw-bold';
                } else {
                    btnDesa.className = 'btn btn-sm btn-light border-0 text-muted rounded-pill px-2.5 py-1 fw-bold';
                    btnKec.className = 'btn btn-sm btn-emerald rounded-pill px-2.5 py-1 fw-bold';
                }
            }
            updatePodesChart();
        }

        function renderPodesChart() {
            const colSelect = document.getElementById('podesChartColSelect');
            if (!colSelect) return;

            if (!currentColumns || currentColumns.length === 0) return;

            const prevVal = colSelect.value;
            colSelect.innerHTML = '';
            currentColumns.forEach(c => {
                const opt = document.createElement('option');
                opt.value = c.col;
                opt.textContent = `Kol ${c.col} - ${c.label}`;
                colSelect.appendChild(opt);
            });

            if (prevVal && currentColumns.some(c => String(c.col) === String(prevVal))) {
                colSelect.value = prevVal;
            } else {
                colSelect.value = currentColumns[0].col;
            }

            updatePodesChart();
        }

        function updatePodesChart() {
            const canvas = document.getElementById('podesChartCanvas');
            if (!canvas || typeof Chart === 'undefined') return;

            const colSelect = document.getElementById('podesChartColSelect');
            const typeSelect = document.getElementById('podesChartTypeSelect');
            const selectedCol = colSelect ? colSelect.value : (currentColumns[0] ? currentColumns[0].col : null);
            if (!selectedCol) return;

            const colObj = currentColumns.find(c => String(c.col) === String(selectedCol));
            const colLabel = colObj ? colObj.label : `Kolom ${selectedCol}`;

            const labels = [];
            const values = [];
            const backgroundColors = [];
            const borderColors = [];

            let activeVal = 0;
            let sumVal = 0;
            let countNumeric = 0;
            let maxVal = -Infinity;
            let minVal = Infinity;
            let maxName = '-';
            let minName = '-';

            if (chartCompareScope === 'desa') {
                // ==========================================
                // SKOP 1: PERBANDINGAN ANTAR DESA (SE-KECAMATAN)
                // ==========================================
                const desaRows = (currentKecamatanRows || []).filter(r => !r.is_total && r.desa);

                const badge = document.getElementById('chartDesaCountBadge');
                if (badge) badge.textContent = `${desaRows.length} Desa (Kec. ${currentKec})`;

                const footerKec = document.getElementById('chartKecamatanNameFooter');
                if (footerKec) footerKec.textContent = `Kecamatan ${currentKec}`;

                const footerHint = document.getElementById('chartFooterHint');
                if (footerHint) {
                    footerHint.innerHTML = `<i class="bi bi-info-circle text-primary me-1"></i>Warna <strong class="text-success">hijau</strong> menandai desa aktif (<span id="chartActiveLegend">Desa ${currentDesa}</span>). Klik batang grafik untuk memilih desa.`;
                }

                desaRows.forEach(r => {
                    const dName = r.desa ? r.desa.trim() : '';
                    labels.push(dName);

                    const raw = r.values ? r.values[selectedCol] : 0;
                    let num = 0;
                    if (raw !== null && raw !== undefined) {
                        const clean = String(raw).replace(',', '.').replace(/[^0-9.-]/g, '');
                        num = parseFloat(clean);
                        if (isNaN(num)) num = 0;
                    }

                    values.push(num);
                    sumVal += num;
                    countNumeric++;

                    if (num > maxVal) {
                        maxVal = num;
                        maxName = dName;
                    }
                    if (num < minVal) {
                        minVal = num;
                        minName = dName;
                    }

                    const isCurrent = currentDesa && dName.toUpperCase() === currentDesa.toUpperCase();
                    if (isCurrent) {
                        activeVal = num;
                        backgroundColors.push('rgba(5, 150, 105, 0.85)'); // Emerald Green
                        borderColors.push('#047857');
                    } else {
                        backgroundColors.push('rgba(14, 165, 233, 0.65)'); // Sky/Blue
                        borderColors.push('#0284c7');
                    }
                });

                if (maxVal === -Infinity) maxVal = 0;
                if (minVal === Infinity) minVal = 0;
                const avgVal = countNumeric > 0 ? (sumVal / countNumeric).toFixed(1) : '0';

                // Update Mini Stat Cards untuk Antar Desa
                const statActiveLabel = document.getElementById('chartStatActiveLabel');
                if (statActiveLabel) statActiveLabel.textContent = currentDesa ? `Desa ${currentDesa}` : 'Desa Terpilih';
                const statActiveValEl = document.getElementById('chartStatActiveValue');
                if (statActiveValEl) statActiveValEl.textContent = formatCleanValue(activeVal);

                const statAvgLabel = document.getElementById('chartStatAvgLabel');
                if (statAvgLabel) statAvgLabel.textContent = `Rata-Rata Kec. ${currentKec}`;
                const statAvgEl = document.getElementById('chartStatAvgValue');
                if (statAvgEl) statAvgEl.textContent = avgVal;

                const statMaxLabel = document.getElementById('chartStatMaxLabel');
                if (statMaxLabel) statMaxLabel.textContent = 'Desa Tertinggi';
                const statMaxEl = document.getElementById('chartStatMaxValue');
                if (statMaxEl) statMaxEl.textContent = `${formatCleanValue(maxVal)} (${maxName})`;

                const statMinLabel = document.getElementById('chartStatMinLabel');
                if (statMinLabel) statMinLabel.textContent = 'Desa Terendah';
                const statMinEl = document.getElementById('chartStatMinValue');
                if (statMinEl) statMinEl.textContent = `${formatCleanValue(minVal)} (${minName})`;

            } else {
                // ==========================================
                // SKOP 2: PERBANDINGAN ANTAR KECAMATAN (15 KECAMATAN)
                // ==========================================
                const allKecs = (KECAMATAN_DATA && KECAMATAN_DATA.length > 0)
                    ? KECAMATAN_DATA.map(k => k.nama.toUpperCase())
                    : ['RANTEANGIN', 'LAMBAI', 'WAWO', 'LASUSUA', 'KATOI', 'KODEOHA', 'TIWU', 'NGAPA', 'WATUNOHU', 'PAKUE', 'PAKUE UTARA', 'PAKUE TENGAH', 'BATU PUTIH', 'POREHU', 'TOLALA'];

                const kecMap = {};
                allKecs.forEach(k => {
                    kecMap[k] = { sum: 0, count: 0 };
                });

                // Agregasi nilai per kecamatan dari seluruh baris desa
                (currentAllRows || []).forEach(r => {
                    if (!r.is_total && r.desa && r.kecamatan) {
                        const kName = r.kecamatan.toUpperCase();
                        if (kecMap[kName] !== undefined) {
                            const raw = r.values ? r.values[selectedCol] : 0;
                            if (raw !== null && raw !== undefined) {
                                const clean = String(raw).replace(',', '.').replace(/[^0-9.-]/g, '');
                                const num = parseFloat(clean);
                                if (!isNaN(num)) {
                                    kecMap[kName].sum += num;
                                    kecMap[kName].count++;
                                }
                            }
                        }
                    }
                });

                // Fallback ke baris is_total jika suatu kecamatan tidak punya baris desa terpisah
                allKecs.forEach(kName => {
                    if (kecMap[kName].count === 0) {
                        const totalRow = (currentAllRows || []).find(r => r.is_total && r.kecamatan && r.kecamatan.toUpperCase() === kName && r.values && r.values[selectedCol] !== undefined);
                        if (totalRow) {
                            const raw = totalRow.values[selectedCol];
                            const clean = String(raw).replace(',', '.').replace(/[^0-9.-]/g, '');
                            const num = parseFloat(clean);
                            if (!isNaN(num)) {
                                kecMap[kName].sum = num;
                                kecMap[kName].count = 1;
                            }
                        }
                    }
                });

                const badge = document.getElementById('chartDesaCountBadge');
                if (badge) badge.textContent = `15 Kecamatan (Kolaka Utara)`;

                const footerKec = document.getElementById('chartKecamatanNameFooter');
                if (footerKec) footerKec.textContent = `Kolaka Utara (15 Kec.)`;

                const footerHint = document.getElementById('chartFooterHint');
                if (footerHint) {
                    footerHint.innerHTML = `<i class="bi bi-info-circle text-primary me-1"></i>Warna <strong class="text-success">hijau</strong> menandai kecamatan aktif (<span id="chartActiveLegend">Kec. ${currentKec}</span>). Klik batang grafik untuk berpindah kecamatan.`;
                }

                allKecs.forEach(kName => {
                    labels.push(kName);
                    const num = kecMap[kName].sum;
                    values.push(num);
                    sumVal += num;
                    countNumeric++;

                    if (num > maxVal) {
                        maxVal = num;
                        maxName = kName;
                    }
                    if (num < minVal) {
                        minVal = num;
                        minName = kName;
                    }

                    const isCurrent = currentKec && kName.toUpperCase() === currentKec.toUpperCase();
                    if (isCurrent) {
                        activeVal = num;
                        backgroundColors.push('rgba(5, 150, 105, 0.85)'); // Emerald Green
                        borderColors.push('#047857');
                    } else {
                        backgroundColors.push('rgba(99, 102, 241, 0.65)'); // Indigo
                        borderColors.push('#4f46e5');
                    }
                });

                if (maxVal === -Infinity) maxVal = 0;
                if (minVal === Infinity) minVal = 0;
                const avgVal = countNumeric > 0 ? (sumVal / countNumeric).toFixed(1) : '0';

                // Update Mini Stat Cards untuk Antar Kecamatan
                const statActiveLabel = document.getElementById('chartStatActiveLabel');
                if (statActiveLabel) statActiveLabel.textContent = `Kecamatan ${currentKec}`;
                const statActiveValEl = document.getElementById('chartStatActiveValue');
                if (statActiveValEl) statActiveValEl.textContent = formatCleanValue(activeVal);

                const statAvgLabel = document.getElementById('chartStatAvgLabel');
                if (statAvgLabel) statAvgLabel.textContent = 'Rata-Rata Kab. Kolut';
                const statAvgEl = document.getElementById('chartStatAvgValue');
                if (statAvgEl) statAvgEl.textContent = avgVal;

                const statMaxLabel = document.getElementById('chartStatMaxLabel');
                if (statMaxLabel) statMaxLabel.textContent = 'Kecamatan Tertinggi';
                const statMaxEl = document.getElementById('chartStatMaxValue');
                if (statMaxEl) statMaxEl.textContent = `${formatCleanValue(maxVal)} (${maxName})`;

                const statMinLabel = document.getElementById('chartStatMinLabel');
                if (statMinLabel) statMinLabel.textContent = 'Total Kabupaten (15 Kec.)';
                const statMinEl = document.getElementById('chartStatMinValue');
                if (statMinEl) statMinEl.textContent = formatCleanValue(sumVal);
            }

            // Destroy previous Chart instance
            if (podesChartInstance) {
                podesChartInstance.destroy();
                podesChartInstance = null;
            }

            const selectedType = typeSelect ? typeSelect.value : 'bar';
            const isHorizontal = selectedType === 'horizontalBar';
            const chartType = isHorizontal ? 'bar' : selectedType;

            const ctx = canvas.getContext('2d');
            podesChartInstance = new Chart(ctx, {
                type: chartType,
                data: {
                    labels: labels,
                    datasets: [{
                        label: chartCompareScope === 'kecamatan' ? `Total ${colLabel}` : colLabel,
                        data: values,
                        backgroundColor: chartType === 'doughnut' ? [
                            '#059669', '#0284c7', '#f59e0b', '#ec4899', '#8b5cf6', 
                            '#06b6d4', '#10b981', '#6366f1', '#14b8a6', '#f97316',
                            '#84cc16', '#a855f7', '#64748b', '#e11d48', '#3b82f6'
                        ] : backgroundColors,
                        borderColor: chartType === 'doughnut' ? '#ffffff' : borderColors,
                        borderWidth: chartType === 'doughnut' ? 2 : 1.5,
                        borderRadius: chartType === 'bar' ? 6 : 0,
                        fill: chartType === 'line' ? true : false,
                        tension: 0.35
                    }]
                },
                options: {
                    indexAxis: isHorizontal ? 'y' : 'x',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: chartType === 'doughnut',
                            position: 'right',
                            labels: {
                                boxWidth: 12,
                                font: { family: "'Plus Jakarta Sans', sans-serif", size: 11 }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.95)',
                            titleFont: { family: "'Plus Jakarta Sans', sans-serif", size: 12, weight: 'bold' },
                            bodyFont: { family: "'JetBrains Mono', monospace", size: 12 },
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(context) {
                                    const prefix = chartCompareScope === 'kecamatan' ? 'Total' : '';
                                    return ` ${prefix} ${colLabel}: ${formatCleanValue(context.raw)}`;
                                }
                            }
                        }
                    },
                    scales: chartType === 'doughnut' ? {} : {
                        x: {
                            grid: { display: isHorizontal, color: '#f1f5f9' },
                            ticks: {
                                font: { family: "'Plus Jakarta Sans', sans-serif", size: 11, weight: '600' },
                                color: '#475569',
                                maxRotation: isHorizontal ? 0 : 45
                            }
                        },
                        y: {
                            grid: { display: !isHorizontal, color: '#f1f5f9' },
                            ticks: {
                                font: { family: "'JetBrains Mono', monospace", size: 11 },
                                color: '#64748b',
                                beginAtZero: true
                            }
                        }
                    },
                    onClick: (e, elements) => {
                        if (elements && elements.length > 0) {
                            const idx = elements[0].index;
                            const clickedTarget = labels[idx];
                            if (clickedTarget) {
                                if (chartCompareScope === 'desa') {
                                    selectDesaFromChart(clickedTarget);
                                } else {
                                    selectKecamatanFromChart(clickedTarget);
                                }
                            }
                        }
                    }
                }
            });
        }

        function selectDesaFromChart(desaName) {
            const desaSelect = document.getElementById('podesSelectDesa');
            if (desaSelect) {
                desaSelect.value = desaName.toUpperCase();
                currentDesa = desaName.toUpperCase();
                updateActiveDesaBadge();
                updatePodesChart();
            }
        }

        function selectKecamatanFromChart(kecName) {
            const kecSelect = document.getElementById('podesSelectKec');
            if (kecSelect && !kecSelect.classList.contains('d-none')) {
                kecSelect.value = kecName.toUpperCase();
                currentKec = kecName.toUpperCase();
                populateDesaSelect();
                loadPodesTableData();
            }
        }

        // Submit Form via AJAX
        async function loadPodesSummaryFields(kec, desa) {
            try {
                const res = await fetch(`/admin/podes/summary?kecamatan=${encodeURIComponent(kec)}&desa=${encodeURIComponent(desa)}&_t=${Date.now()}`, { cache: 'no-store' });
                const json = await res.json();
                if (res.ok && json.success && json.summary) {
                    const s = json.summary;
                    document.getElementById('sumInputDusun').value = s.dusun ?? 0;
                    document.getElementById('sumInputLuas').value = s.luas_km2 ?? 0;
                }
            } catch (e) {}
        }

        async function savePodesSummaryFields() {
            const btn = document.getElementById('btnSavePodesSummary');
            const orig = btn ? btn.innerHTML : '';
            if (btn) { btn.disabled = true; btn.innerHTML = 'Menyimpan...'; }
            try {
                const res = await fetch('/admin/podes/save-summary', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        kecamatan: currentKec,
                        desa: currentDesa,
                        dusun: Number(document.getElementById('sumInputDusun').value || 0),
                        luas_km2: Number(document.getElementById('sumInputLuas').value || 0),
                    })
                });
                const json = await res.json();
                if (res.ok && json.success) {
                    showToast('✅ ' + json.message);
                } else {
                    alert(json.message || 'Gagal menyimpan data dusun & luas wilayah.');
                }
            } catch (err) {
                alert('Terjadi kesalahan koneksi saat menyimpan.');
            } finally {
                if (btn) { btn.disabled = false; btn.innerHTML = orig; }
            }
        }

        async function submitPodesForm(e) {
            if (e) e.preventDefault();

            const inputs = document.querySelectorAll('.podes-form-input');
            const values = {};
            inputs.forEach(inp => {
                values[inp.getAttribute('data-col')] = inp.value;
            });

            try {
                const res = await fetch('/admin/podes/save', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        module: currentModule,
                        table: currentTable,
                        kecamatan: currentKec,
                        desa: currentDesa,
                        values: values
                    })
                });

                const data = await res.json();
                if (data.success) {
                    showToast('✅ ' + data.message);
                    const statusIndicator = document.getElementById('formSaveStatusIndicator');
                    if (statusIndicator) {
                        const now = new Date();
                        const timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                        statusIndicator.innerHTML = `
                            <span class="rounded-circle bg-success d-inline-block" style="width: 8px; height: 8px;"></span>
                            <span id="formSaveStatusText">Tersimpan &amp; Terintegrasi ke /portal/peta · ${timeStr}</span>
                        `;
                    }
                    loadPodesTableData();
                    if (data.portal_aggregate) {
                        PORTAL_AGGREGATE_STATE = data.portal_aggregate;
                        if (!PORTAL_AGGREGATE_STATE.is_custom && typeof setPortalAggregateFormValues === 'function') {
                            setPortalAggregateFormValues(PORTAL_AGGREGATE_STATE.active);
                        }
                    }
                } else {
                    alert(data.message || 'Gagal menyimpan data.');
                }
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan jaringan.');
            }
        }

        // Sinkronisasi manual seluruh data PODES ke /portal/peta
        async function syncPodesToPortalManual() {
            const btn = document.getElementById('btnSyncPortalPeta');
            const originalHtml = btn ? btn.innerHTML : '';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm text-success" role="status"></span> Menyinkronkan...';
            }

            try {
                const res = await fetch('/admin/podes/sync-portal', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                const data = await res.json();
                if (data.success) {
                    showToast('🚀 ' + (data.message || 'Data PODES berhasil disinkronkan ke /portal/peta!'));
                } else {
                    alert(data.message || 'Gagal menyinkronkan data.');
                }
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan jaringan saat menyinkronkan ke /portal/peta.');
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                }
            }
        }

        async function saveAndNextTable() {
            await submitPodesForm();
            const cat = PODES_CATALOG.find(c => c.file === currentModule);
            if (cat && cat.tables) {
                const currentIdx = cat.tables.findIndex(t => t.sheet === currentTable);
                if (currentIdx !== -1 && currentIdx + 1 < cat.tables.length) {
                    selectPodesTable(cat.tables[currentIdx + 1].sheet);
                } else {
                    alert('Ini adalah tabel terakhir pada modul ini. Silakan pilih modul berikutnya pada sidebar.');
                }
            }
        }

        // Toast feedback (Aesthetic Desa Madani Card)
        function showToast(msg) {
            const cleanMsg = String(msg || '').replace(/^[✅✓⚠️ℹ️\s]+/, '').trim();
            const toastEl = document.createElement('div');
            toastEl.className = 'position-fixed bottom-0 end-0 p-3 p-sm-4';
            toastEl.style.zIndex = '1090';
            toastEl.innerHTML = `
                <div class="d-flex align-items-start gap-3 bg-white border border-success-subtle rounded-4 shadow-lg p-3.5" role="alert" style="max-width: 390px; backdrop-filter: blur(12px); box-shadow: 0 18px 40px -12px rgba(6, 78, 59, 0.22);">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px; background: #ecfdf5; color: #059669;">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                    </div>
                    <div class="flex-grow-1 pt-0.5">
                        <div class="fw-black text-dark" style="font-size: 12.5px;">Berhasil Disimpan</div>
                        <div class="text-secondary mt-0.5" style="font-size: 12px; line-height: 1.45;">${cleanMsg}</div>
                    </div>
                    <button type="button" class="btn btn-sm btn-light rounded-circle p-1 d-flex align-items-center justify-content-center flex-shrink-0 text-secondary" style="width: 26px; height: 26px;" onclick="this.closest('.position-fixed').remove()" aria-label="Tutup">
                        <i class="bi bi-x-lg" style="font-size: 10px;"></i>
                    </button>
                </div>
            `;
            document.body.appendChild(toastEl);
            setTimeout(() => {
                toastEl.remove();
            }, 3800);
        }

        async function onPodesPeriodChange(selectEl) {
            if (!selectEl) return;
            let chosen = selectEl.value;

            if (chosen === '__CUSTOM__') {
                const customLabel = await showAdminPrompt('Masukkan label tahun atau periode PODES baru yang akan digunakan.', 'PODES 2027', {
                    title: 'Tambah Tahun / Periode PODES',
                    placeholder: 'Contoh: PODES 2027',
                    confirmText: 'Simpan Periode'
                });
                if (!customLabel || !customLabel.trim()) {
                    selectEl.value = activePodesPeriod;
                    return;
                }
                chosen = customLabel.trim();
            }

            const prevPeriod = activePodesPeriod;
            selectEl.disabled = true;

            try {
                const res = await fetch('/admin/podes/set-periode', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify({ period: chosen })
                });
                const data = await res.json();

                if (res.ok && data.success) {
                    activePodesPeriod = data.active_period || chosen;
                    const periods = Array.isArray(data.available_periods) ? data.available_periods : [];
                    if (periods.length > 0) {
                        selectEl.innerHTML = periods.map(p =>
                            `<option value="${escapeHtml(p)}" ${p === activePodesPeriod ? 'selected' : ''}>${escapeHtml(p)}</option>`
                        ).join('') + '<option value="__CUSTOM__">+ Tahun Lain...</option>';
                    } else if (!Array.from(selectEl.options).some(o => o.value === activePodesPeriod)) {
                        const opt = new Option(activePodesPeriod, activePodesPeriod, true, true);
                        selectEl.add(opt, selectEl.options.length - 1);
                    }
                    selectEl.value = activePodesPeriod;

                    const overviewPeriod = document.getElementById('overviewTahunBasisData');
                    if (overviewPeriod) overviewPeriod.textContent = activePodesPeriod;
                    const sidebarPeriod = document.getElementById('summarySidebarPeriode');
                    if (sidebarPeriod) sidebarPeriod.textContent = activePodesPeriod;

                    showToast('📅 ' + (data.message || `Periode PODES diubah ke ${activePodesPeriod}`));
                } else {
                    selectEl.value = prevPeriod;
                    showToast('⚠️ ' + (data.message || 'Gagal mengubah tahun periode PODES.'));
                }
            } catch (err) {
                selectEl.value = prevPeriod;
                showToast('⚠️ Terjadi kesalahan saat menyimpan tahun periode PODES.');
            } finally {
                selectEl.disabled = false;
            }
        }

        function openSyncSpreadsheetModal() {
            if (syncModal) syncModal.show();
        }

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        let excelPreviewState = {
            uploadToken: '',
            filename: '',
            sheets: [],
            selectedSheet: '',
            title: '',
            columns: [],
            previewRows: [],
            totalRows: 0,
            suggestedKeyCol: 'A',
            targetColumns: []
        };

        function openUploadExcelModal() {
            const feedback = document.getElementById('uploadExcelFeedback');
            if (feedback) {
                feedback.className = 'alert d-none small py-2 px-3 rounded-3 mb-3';
                feedback.textContent = '';
            }
            populateImportTargetSelectors();
            if (uploadExcelModal) uploadExcelModal.show();
        }

        function onExcelFileSelected(inputEl) {
            const metaEl = document.getElementById('selectedExcelFileMeta');
            const file = inputEl && inputEl.files ? inputEl.files[0] : null;
            if (!file) {
                if (metaEl) metaEl.textContent = 'Pilih file .xlsx untuk membaca isi sheet, kolom, dan contoh datanya secara otomatis.';
                return;
            }
            const kb = (file.size / 1024).toFixed(1);
            if (metaEl) {
                metaEl.innerHTML = `<strong class="text-success"><i class="bi bi-check-circle-fill me-1"></i>${file.name}</strong> (${kb} KB) &mdash; sedang membaca isi dokumen...`;
            }
            previewUploadedExcelFile();
        }

        function downloadPodesTemplate(moduleFile = null) {
            const mod = moduleFile || document.getElementById('templatePodesModuleSelect')?.value || currentModule;
            if (!mod) return;
            window.location.href = `/admin/podes/template?module=${encodeURIComponent(mod)}`;
        }

        let manageTemplatesItems = [];

        async function openManagePodesTemplatesModal() {
            const fb = document.getElementById('manageTemplatesFeedback');
            if (fb) {
                fb.className = 'alert d-none small py-2 px-3 rounded-3 mb-3';
                fb.textContent = '';
            }
            if (managePodesTemplatesModal) managePodesTemplatesModal.show();
            await loadManagePodesTemplatesList();
        }

        async function loadManagePodesTemplatesList() {
            const tbody = document.getElementById('manageTemplatesTableBody');
            try {
                const res = await fetch('/admin/podes/templates', {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    manageTemplatesItems = Array.isArray(data.templates) ? data.templates : [];
                    renderManagePodesTemplatesTable();
                } else if (tbody) {
                    tbody.innerHTML = '<tr><td colspan="4" class="text-center text-danger py-4">Gagal memuat daftar template file.</td></tr>';
                }
            } catch (err) {
                if (tbody) {
                    tbody.innerHTML = '<tr><td colspan="4" class="text-center text-danger py-4">Terjadi kesalahan jaringan saat memuat daftar template.</td></tr>';
                }
            }
        }

        function renderManagePodesTemplatesTable() {
            const tbody = document.getElementById('manageTemplatesTableBody');
            const badge = document.getElementById('manageTemplatesCustomBadge');
            const q = (document.getElementById('manageTemplatesSearchInput')?.value || '').trim().toLowerCase();
            if (!tbody) return;

            const customCount = manageTemplatesItems.filter(it => it.has_custom).length;
            if (badge) {
                badge.textContent = `${customCount} dari ${manageTemplatesItems.length} file memakai template khusus`;
            }

            const filtered = manageTemplatesItems
                .map((item, idx) => ({ item, idx }))
                .filter(({ item }) => q === '' || (item.file || '').toLowerCase().includes(q));

            if (filtered.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">Tidak ada file PODES yang cocok dengan pencarian.</td></tr>';
                return;
            }

            tbody.innerHTML = filtered.map(({ item, idx }, rowNum) => {
                const statusHtml = item.has_custom
                    ? `<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1"><i class="bi bi-check-circle-fill me-1"></i>Template Khusus</span>
                       <div class="text-muted mt-1 text-truncate" style="font-size: 11px; max-width: 280px;" title="${escapeHtml(item.original_name || '')}">
                           File: <strong>${escapeHtml(item.original_name || '-')}</strong>
                       </div>`
                    : `<span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1">Template Bawaan Sistem</span>
                       <div class="text-muted mt-1" style="font-size: 11px;">Otomatis dari ${item.tables_count} sub-tabel master</div>`;

                const resetBtn = item.has_custom
                    ? `<button type="button" onclick="deleteCustomPodesTemplate(${idx})" class="btn btn-xs btn-outline-danger rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 11px;" title="Hapus template khusus dan kembali ke bawaan sistem">
                           <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                       </button>`
                    : '';

                return `<tr>
                    <td class="text-center text-muted font-mono-num">${rowNum + 1}</td>
                    <td>
                        <div class="fw-bold text-dark"><i class="bi bi-file-earmark-excel text-success me-1.5"></i>${escapeHtml(item.file)}</div>
                        <span class="badge bg-light text-secondary border font-mono-num mt-1" style="font-size: 10px;">${item.tables_count} sub-tabel</span>
                    </td>
                    <td>${statusHtml}</td>
                    <td class="text-end">
                        <div class="d-inline-flex flex-wrap align-items-center justify-content-end gap-1.5">
                            <input type="file" id="tplUploadFileInput_${idx}" accept=".xlsx,.xls" class="d-none" onchange="uploadPodesTemplateByIndex(this, ${idx})">
                            <button type="button" id="btnTriggerTplUpload_${idx}" onclick="document.getElementById('tplUploadFileInput_${idx}')?.click()" class="btn btn-xs ${item.has_custom ? 'btn-outline-primary' : 'btn-primary'} rounded-pill px-2.5 py-1 fw-bold" style="font-size: 11px;">
                                <i class="bi bi-cloud-arrow-up me-1"></i>${item.has_custom ? 'Ganti Template' : 'Upload Template'}
                            </button>
                            <a href="/admin/podes/template?module=${encodeURIComponent(item.file)}" class="btn btn-xs btn-white border border-success-subtle text-success rounded-pill px-2.5 py-1 fw-semibold text-decoration-none" style="font-size: 11px; background: #ffffff;">
                                <i class="bi bi-download me-1"></i>Unduh
                            </a>
                            ${resetBtn}
                        </div>
                    </td>
                </tr>`;
            }).join('');
        }

        async function uploadPodesTemplateByIndex(inputEl, idx) {
            const item = manageTemplatesItems[idx];
            const file = inputEl && inputEl.files ? inputEl.files[0] : null;
            if (!item || !file) return;

            const fb = document.getElementById('manageTemplatesFeedback');
            const btn = document.getElementById(`btnTriggerTplUpload_${idx}`);
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Mengunggah...';
            }

            const formData = new FormData();
            formData.append('module', item.file);
            formData.append('template_file', file);

            try {
                const res = await fetch('/admin/podes/upload-template', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: formData
                });
                const data = await res.json();

                if (res.ok && data.success) {
                    if (fb) {
                        fb.className = 'alert alert-success small py-2 px-3 rounded-3 mb-3';
                        fb.textContent = data.message || 'Template berhasil diunggah.';
                    }
                    if (typeof showToast === 'function') showToast('✅ ' + (data.message || 'Template berhasil diunggah.'));
                    await loadManagePodesTemplatesList();
                } else {
                    const errMsg = data?.errors?.template_file?.[0] || data?.message || 'Gagal mengunggah template.';
                    if (fb) {
                        fb.className = 'alert alert-danger small py-2 px-3 rounded-3 mb-3';
                        fb.textContent = errMsg;
                    }
                }
            } catch (err) {
                if (fb) {
                    fb.className = 'alert alert-danger small py-2 px-3 rounded-3 mb-3';
                    fb.textContent = 'Terjadi kesalahan saat mengunggah file template.';
                }
            } finally {
                inputEl.value = '';
                if (btn) btn.disabled = false;
            }
        }

        async function deleteCustomPodesTemplate(idx) {
            const item = manageTemplatesItems[idx];
            if (!item) return;

            const fb = document.getElementById('manageTemplatesFeedback');
            try {
                const res = await fetch(`/admin/podes/template?module=${encodeURIComponent(item.file)}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    }
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    if (fb) {
                        fb.className = 'alert alert-info small py-2 px-3 rounded-3 mb-3';
                        fb.textContent = data.message;
                    }
                    if (typeof showToast === 'function') showToast('🔄 ' + data.message);
                    await loadManagePodesTemplatesList();
                }
            } catch (err) {
                if (fb) {
                    fb.className = 'alert alert-danger small py-2 px-3 rounded-3 mb-3';
                    fb.textContent = 'Gagal mereset template khusus.';
                }
            }
        }

        function populateImportTargetSelectors() {
            const tplSel = document.getElementById('templatePodesModuleSelect');
            if (tplSel && currentModule) tplSel.value = currentModule;
            const modSel = document.getElementById('importTargetModuleSelect');
            if (!modSel) return;
            modSel.innerHTML = (PODES_CATALOG || []).map(c =>
                `<option value="${escapeHtml(c.file)}">${escapeHtml(c.file)}</option>`
            ).join('');
            if (currentModule) modSel.value = currentModule;
            onImportTargetModuleChanged(currentTable);
        }

        function onImportTargetModuleChanged(preferredTable = null) {
            const modSel = document.getElementById('importTargetModuleSelect');
            const tblSel = document.getElementById('importTargetTableSelect');
            if (!modSel || !tblSel) return;
            const cat = (PODES_CATALOG || []).find(c => c.file === modSel.value);
            const tables = (cat && Array.isArray(cat.tables)) ? cat.tables : [];
            tblSel.innerHTML = tables.map(t =>
                `<option value="${escapeHtml(t.sheet)}">${escapeHtml(t.sheet)} — ${escapeHtml(t.title || t.sheet)}</option>`
            ).join('');
            if (preferredTable && tables.some(t => t.sheet === preferredTable)) {
                tblSel.value = preferredTable;
            }
            onImportTargetTableChanged();
        }

        async function onImportTargetTableChanged() {
            const mod = document.getElementById('importTargetModuleSelect')?.value;
            const tbl = document.getElementById('importTargetTableSelect')?.value;
            if (!mod || !tbl) return;
            try {
                const res = await fetch(`/admin/podes/table-data?module=${encodeURIComponent(mod)}&table=${encodeURIComponent(tbl)}&kecamatan=LASUSUA`, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                excelPreviewState.targetColumns = (res.ok && data.success && Array.isArray(data.columns)) ? data.columns : [];
            } catch (err) {
                excelPreviewState.targetColumns = [];
            }
            if (excelPreviewState.columns.length > 0) {
                renderExcelColumnsChecklist();
                renderExcelPreviewTable();
            }
        }

        async function previewUploadedExcelFile(sheetOverride = null) {
            const fileInput = document.getElementById('podesExcelFileInput');
            const feedback = document.getElementById('uploadExcelFeedback');
            const btn = document.getElementById('btnPreviewUploadExcel');
            const metaEl = document.getElementById('selectedExcelFileMeta');
            const ws = document.getElementById('excelPreviewWorkspace');

            const file = fileInput && fileInput.files ? fileInput.files[0] : null;
            if (!sheetOverride && !file) {
                if (feedback) {
                    feedback.className = 'alert alert-warning small py-2 px-3 rounded-3 mb-3';
                    feedback.textContent = 'Pilih file Excel (.xlsx) terlebih dahulu.';
                }
                return;
            }

            if (feedback) feedback.classList.add('d-none');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span><span>Membaca...</span>';
            }

            const formData = new FormData();
            if (sheetOverride && excelPreviewState.uploadToken) {
                formData.append('upload_token', excelPreviewState.uploadToken);
                formData.append('filename', excelPreviewState.filename);
                formData.append('sheet', sheetOverride);
            } else if (file) {
                formData.append('excel_file', file);
            }

            try {
                const res = await fetch('/admin/podes/preview-excel', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: formData
                });
                const data = await res.json();

                if (res.ok && data.success) {
                    excelPreviewState.uploadToken = data.upload_token;
                    excelPreviewState.filename = data.filename;
                    excelPreviewState.sheets = data.sheets || [];
                    excelPreviewState.selectedSheet = data.selected_sheet || '';
                    excelPreviewState.title = data.title || data.selected_sheet || '';
                    excelPreviewState.columns = data.columns || [];
                    excelPreviewState.previewRows = data.preview_rows || [];
                    excelPreviewState.totalRows = data.total_rows || 0;
                    excelPreviewState.suggestedKeyCol = data.suggested_key_col || 'A';

                    if (ws) ws.classList.remove('d-none');
                    if (metaEl) {
                        metaEl.innerHTML = `<strong class="text-success"><i class="bi bi-check-circle-fill me-1"></i>${escapeHtml(data.filename)}</strong> terbaca (${data.total_rows} baris data, ${excelPreviewState.sheets.length} sheet).`;
                    }

                    const sheetSel = document.getElementById('previewExcelSheetSelect');
                    if (sheetSel) {
                        sheetSel.innerHTML = excelPreviewState.sheets.map(s =>
                            `<option value="${escapeHtml(s.name)}">${escapeHtml(s.name)}</option>`
                        ).join('');
                        sheetSel.value = excelPreviewState.selectedSheet;
                    }

                    const keySel = document.getElementById('importKeyColSelect');
                    if (keySel) {
                        keySel.innerHTML = excelPreviewState.columns.map(c =>
                            `<option value="${escapeHtml(c.col)}">Kolom ${escapeHtml(c.col)} — ${escapeHtml(c.label)}</option>`
                        ).join('');
                        keySel.value = excelPreviewState.suggestedKeyCol;
                    }

                    await onImportTargetTableChanged();
                    renderExcelColumnsChecklist();
                    renderExcelPreviewTable();
                } else {
                    if (ws) ws.classList.add('d-none');
                    const errMsg = data?.errors?.excel_file?.[0] || data?.message || 'Gagal membaca isi dokumen Excel.';
                    if (feedback) {
                        feedback.className = 'alert alert-danger small py-2 px-3 rounded-3 mb-3';
                        feedback.textContent = errMsg;
                    }
                    if (metaEl) metaEl.textContent = errMsg;
                }
            } catch (err) {
                if (feedback) {
                    feedback.className = 'alert alert-danger small py-2 px-3 rounded-3 mb-3';
                    feedback.textContent = 'Terjadi kesalahan saat membaca dokumen Excel.';
                }
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-eye"></i><span>Baca &amp; Tampilkan Isi Excel</span>';
                }
            }
        }

        function onPreviewSheetChanged(sheetName) {
            if (sheetName) previewUploadedExcelFile(sheetName);
        }

        function renderExcelColumnsChecklist() {
            const container = document.getElementById('excelColumnsChecklist');
            const keyCol = document.getElementById('importKeyColSelect')?.value || excelPreviewState.suggestedKeyCol;
            if (!container) return;

            const tgtCols = excelPreviewState.targetColumns || [];
            container.innerHTML = excelPreviewState.columns.map((c, idx) => {
                const isKey = c.col === keyCol;
                const defaultChecked = !isKey;
                const targetOptions = tgtCols.map(tc => {
                    const selected = tc.col === c.col ? 'selected' : '';
                    return `<option value="${escapeHtml(tc.col)}" ${selected}>Ke Kolom ${escapeHtml(tc.col)} (${escapeHtml((tc.label || '').slice(0, 28))})</option>`;
                }).join('') + `<option value="__NEW__" ${!tgtCols.some(tc => tc.col === c.col) ? 'selected' : ''}>+ Tambah Kolom Baru (${escapeHtml(c.label.slice(0, 20))})</option>`;

                return `
                    <div class="col-12">
                        <div class="p-2 rounded-3 border ${isKey ? 'bg-light opacity-75' : 'bg-white'} d-flex flex-column gap-1.5">
                            <div class="form-check mb-0 d-flex align-items-start gap-2">
                                <input class="form-check-input excel-col-checkbox mt-1" type="checkbox" value="${escapeHtml(c.col)}" data-label="${escapeHtml(c.label)}" id="chkExcelCol_${idx}" ${defaultChecked ? 'checked' : ''} ${isKey ? 'disabled' : ''} onchange="onExcelColumnCheckboxToggle()">
                                <label class="form-check-label small w-100 cursor-pointer" for="chkExcelCol_${idx}">
                                    <div class="d-flex align-items-center justify-content-between gap-1">
                                        <span class="fw-bold text-dark">Kolom ${escapeHtml(c.col)}: ${escapeHtml(c.label)}</span>
                                        ${isKey ? '<span class="badge bg-secondary-subtle text-secondary" style="font-size: 9.5px;">Kunci Desa</span>' : ''}
                                    </div>
                                    <div class="text-muted text-truncate" style="font-size: 10.5px; max-width: 300px;">Contoh: ${escapeHtml(c.sample)}</div>
                                </label>
                            </div>
                            ${!isKey ? `
                                <select class="form-select form-select-sm excel-col-target-map rounded-2" data-source-col="${escapeHtml(c.col)}" style="font-size: 11px;">
                                    ${targetOptions}
                                </select>
                            ` : ''}
                        </div>
                    </div>
                `;
            }).join('');

            onExcelColumnCheckboxToggle();
        }

        function onExcelColumnCheckboxToggle() {
            const checkedCount = document.querySelectorAll('.excel-col-checkbox:checked:not(:disabled)').length;
            const badge = document.getElementById('excelColumnsCountBadge');
            const submitBtn = document.getElementById('btnSubmitUploadExcel');
            if (badge) badge.textContent = `${checkedCount} kolom dipilih`;
            if (submitBtn) submitBtn.disabled = checkedCount === 0 || !excelPreviewState.uploadToken;
            renderExcelPreviewTable();
        }

        function toggleAllPreviewColumns(state) {
            document.querySelectorAll('.excel-col-checkbox:not(:disabled)').forEach(cb => {
                cb.checked = !!state;
            });
            onExcelColumnCheckboxToggle();
        }

        function toggleUploadExcelFullscreen() {
            const dialog = document.getElementById('modalUploadExcelDialog');
            const btn = document.getElementById('btnToggleUploadExcelFullscreen');
            if (!dialog) return;

            const isFullscreen = dialog.classList.toggle('modal-fullscreen');
            if (btn) {
                btn.innerHTML = isFullscreen
                    ? '<i class="bi bi-fullscreen-exit"></i><span>Normal</span>'
                    : '<i class="bi bi-arrows-fullscreen"></i><span>Layar Penuh</span>';
            }
        }

        function setExcelPreviewLayoutMode(mode) {
            const checklistPane = document.getElementById('excelChecklistColumnPane');
            const tablePane = document.getElementById('excelPreviewTablePane');
            const btns = {
                split: document.getElementById('btnExcelLayoutSplit'),
                table: document.getElementById('btnExcelLayoutTable'),
                cols: document.getElementById('btnExcelLayoutCols'),
            };
            if (!checklistPane || !tablePane) return;

            checklistPane.classList.remove('d-none', 'col-lg-4', 'col-12');
            tablePane.classList.remove('d-none', 'col-lg-8', 'col-12');

            if (mode === 'table') {
                checklistPane.classList.add('d-none');
                tablePane.classList.add('col-12');
            } else if (mode === 'cols') {
                tablePane.classList.add('d-none');
                checklistPane.classList.add('col-12');
            } else {
                checklistPane.classList.add('col-lg-4');
                tablePane.classList.add('col-lg-8');
            }

            Object.entries(btns).forEach(([k, el]) => {
                if (!el) return;
                const active = k === mode;
                el.classList.toggle('btn-emerald', active);
                el.classList.toggle('btn-light', !active);
                el.classList.toggle('border-0', !active);
                el.classList.toggle('text-secondary', !active);
            });
        }

        function renderExcelPreviewTable() {
            const thead = document.getElementById('excelPreviewTableHead');
            const tbody = document.getElementById('excelPreviewTableBody');
            const titleBadge = document.getElementById('excelPreviewTitleBadge');
            const summaryBadge = document.getElementById('excelPreviewRowsSummary');
            if (!thead || !tbody) return;

            const keyCol = document.getElementById('importKeyColSelect')?.value || excelPreviewState.suggestedKeyCol;
            const searchQuery = (document.getElementById('previewExcelRowSearch')?.value || '').trim().toLowerCase();
            const selectedSet = new Set(
                Array.from(document.querySelectorAll('.excel-col-checkbox:checked:not(:disabled)')).map(cb => cb.value)
            );

            const filteredRows = searchQuery === ''
                ? excelPreviewState.previewRows
                : excelPreviewState.previewRows.filter(r =>
                    Object.values(r.values || {}).some(v => String(v ?? '').toLowerCase().includes(searchQuery))
                );

            if (titleBadge) titleBadge.textContent = `(${excelPreviewState.title})`;
            if (summaryBadge) {
                const shown = filteredRows.length;
                summaryBadge.textContent = searchQuery === ''
                    ? `Menampilkan seluruh ${excelPreviewState.totalRows} baris`
                    : `${shown} dari ${excelPreviewState.totalRows} baris`;
            }

            thead.innerHTML = `<tr>
                <th class="text-center text-muted excel-sticky-col-row" style="width: 44px; min-width: 44px;">Baris</th>
                ${excelPreviewState.columns.map(c => {
                    const isSel = selectedSet.has(c.col);
                    const isKey = c.col === keyCol;
                    const stickyCls = isKey ? 'excel-sticky-col-key' : '';
                    const cls = isSel ? 'table-success text-success-emphasis' : (isKey ? 'table-secondary' : '');
                    return `<th class="${cls} ${stickyCls}" style="min-width: 115px; max-width: 190px;">
                        <div class="font-mono-num" style="font-size: 10px;">Kolom ${escapeHtml(c.col)} ${isKey ? '(Desa)' : (isSel ? '✓' : '')}</div>
                        <div>${escapeHtml(c.label)}</div>
                    </th>`;
                }).join('')}
            </tr>`;

            if (filteredRows.length === 0) {
                tbody.innerHTML = `<tr><td colspan="${excelPreviewState.columns.length + 1}" class="text-center text-muted py-4">Tidak ada baris yang cocok dengan pencarian "${escapeHtml(searchQuery)}".</td></tr>`;
                return;
            }

            tbody.innerHTML = filteredRows.map(r => `<tr>
                <td class="text-center text-muted font-mono-num excel-sticky-col-row" style="width: 44px; min-width: 44px;">${r.row}</td>
                ${excelPreviewState.columns.map(c => {
                    const isSel = selectedSet.has(c.col);
                    const isKey = c.col === keyCol;
                    const stickyCls = isKey ? 'excel-sticky-col-key fw-semibold' : '';
                    const cls = isSel ? 'table-success fw-semibold' : '';
                    return `<td class="${cls} ${stickyCls}">${escapeHtml((r.values && r.values[c.col]) ?? '')}</td>`;
                }).join('')}
            </tr>`).join('');
        }

        async function submitImportSelectedExcelColumns(e) {
            e.preventDefault();
            const btn = document.getElementById('btnSubmitUploadExcel');
            const feedback = document.getElementById('uploadExcelFeedback');

            const targetModule = document.getElementById('importTargetModuleSelect')?.value || currentModule;
            const targetTable = document.getElementById('importTargetTableSelect')?.value || currentTable;
            const keyCol = document.getElementById('importKeyColSelect')?.value || 'A';

            const selectedColumns = [];
            document.querySelectorAll('.excel-col-checkbox:checked:not(:disabled)').forEach(cb => {
                const srcCol = cb.value;
                const mapSelect = document.querySelector(`.excel-col-target-map[data-source-col="${srcCol}"]`);
                selectedColumns.push({
                    source_col: srcCol,
                    target_col: mapSelect ? mapSelect.value : srcCol,
                    label: cb.getAttribute('data-label') || ''
                });
            });

            if (!excelPreviewState.uploadToken || selectedColumns.length === 0) {
                if (feedback) {
                    feedback.className = 'alert alert-warning small py-2 px-3 rounded-3 mb-3';
                    feedback.textContent = 'Baca file Excel dan pilih minimal 1 kolom terlebih dahulu.';
                }
                return;
            }

            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menginput Kolom...';
            }
            if (feedback) feedback.classList.add('d-none');

            try {
                const res = await fetch('/admin/podes/import-excel-columns', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify({
                        upload_token: excelPreviewState.uploadToken,
                        sheet: excelPreviewState.selectedSheet,
                        target_module: targetModule,
                        target_table: targetTable,
                        key_col: keyCol,
                        selected_columns: selectedColumns
                    })
                });
                const data = await res.json();

                if (res.ok && data.success) {
                    if (uploadExcelModal) uploadExcelModal.hide();
                    document.getElementById('formUploadPodesExcel')?.reset();
                    document.getElementById('excelPreviewWorkspace')?.classList.add('d-none');
                    excelPreviewState.uploadToken = '';
                    if (typeof showToast === 'function') {
                        showToast(data.message || 'Kolom Excel berhasil diinput!');
                    }
                    if (targetModule === currentModule && targetTable === currentTable && typeof loadPodesTableData === 'function') {
                        loadPodesTableData();
                    }
                    if (data.portal_aggregate) {
                        PORTAL_AGGREGATE_STATE = data.portal_aggregate;
                        if (!PORTAL_AGGREGATE_STATE.is_custom && typeof setPortalAggregateFormValues === 'function') {
                            setPortalAggregateFormValues(PORTAL_AGGREGATE_STATE.active);
                        }
                    }
                } else {
                    const errMsg = data?.message || 'Gagal mengimpor kolom terpilih.';
                    if (feedback) {
                        feedback.className = 'alert alert-danger small py-2 px-3 rounded-3 mb-3';
                        feedback.textContent = errMsg;
                    }
                }
            } catch (err) {
                if (feedback) {
                    feedback.className = 'alert alert-danger small py-2 px-3 rounded-3 mb-3';
                    feedback.textContent = 'Terjadi gangguan jaringan saat mengimpor kolom.';
                }
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-check2-circle"></i><span>Input Kolom Terpilih</span>';
                }
            }
        }

        function setDesaStatusFilter(statusVal) {
            const selectEl = document.getElementById('selectFilterStatus');
            if (selectEl) {
                selectEl.value = statusVal;
            }
            filterDesaTable();
        }

        function setDesaViewMode(mode) {
            const tableEl = document.getElementById('desaTableContainer');
            const gridEl = document.getElementById('desaGridContainer');
            const btnTable = document.getElementById('btnDesaViewTable');
            const btnCards = document.getElementById('btnDesaViewCards');
            if (!tableEl || !gridEl || !btnTable || !btnCards) return;

            if (mode === 'cards') {
                tableEl.style.display = 'none';
                gridEl.style.display = '';
                btnCards.className = 'btn btn-view-tab active';
                btnTable.className = 'btn btn-view-tab';
            } else {
                gridEl.style.display = 'none';
                tableEl.style.display = '';
                btnTable.className = 'btn btn-view-tab active';
                btnCards.className = 'btn btn-view-tab';
            }
        }

        function filterDesaTable() {
            const searchVal = (document.getElementById('inputSearchDesa')?.value || '').toLowerCase().trim();
            const kecVal = document.getElementById('selectFilterKecamatan')?.value || '';
            const statusVal = document.getElementById('selectFilterStatus')?.value || '';

            const filterCollection = (selector) => {
                let count = 0;
                document.querySelectorAll(selector).forEach(el => {
                    const nama = el.getAttribute('data-nama') || '';
                    const kec = el.getAttribute('data-kecamatan') || '';
                    const st = el.getAttribute('data-status') || '';
                    const komoditas = el.getAttribute('data-komoditas') || '';

                    const matchesSearch = !searchVal || nama.includes(searchVal) || kec.toLowerCase().includes(searchVal) || komoditas.includes(searchVal);
                    const matchesKec = !kecVal || kec === kecVal;
                    const matchesStatus = !statusVal || st === statusVal;

                    if (matchesSearch && matchesKec && matchesStatus) {
                        el.style.display = '';
                        count++;
                    } else {
                        el.style.display = 'none';
                    }
                });
                return count;
            };

            const visibleCount = filterCollection('.desa-row');
            filterCollection('.desa-card-col');

            const countText = document.getElementById('desaTableCountText');
            if (countText) {
                const kecTotal = document.getElementById('masterKecCountSubtitle')?.textContent || '{{ count($kecamatanList) }}';
                countText.innerHTML = `Menampilkan <strong>${visibleCount}</strong> dari <strong>{{ count($flatDesaList) }}</strong> Desa dan Kelurahan di <span id="masterKecCountSubtitle">${kecTotal}</span> Kecamatan`;
            }

            const footerSummary = document.getElementById('desaFooterSummary');
            if (footerSummary) {
                footerSummary.innerHTML = `Menampilkan <strong>${visibleCount}</strong> dari <strong>{{ count($flatDesaList) }}</strong> Desa & Kelurahan di Kabupaten Kolaka Utara`;
            }
        }

        function editDesaData(nama, kec, ipd, status, komoditas, faskes, lat, lng) {
            document.getElementById('modalEditDesaTitle').textContent = 'Edit Wilayah Desa: ' + nama;
            const namaDesaInput = document.getElementById('editModalNamaDesa');
            namaDesaInput.value = nama;
            namaDesaInput.setAttribute('readonly', true);
            namaDesaInput.classList.add('bg-light');

            const kecSelect = document.getElementById('editModalNamaKec');
            kecSelect.value = kec;

            const latEl = document.getElementById('editModalLat');
            const lngEl = document.getElementById('editModalLng');
            if (latEl) latEl.value = lat || '-3.5291';
            if (lngEl) lngEl.value = lng || '120.9855';

            if (editDesaModal) editDesaModal.show();
        }

        function openNewDesaModal() {
            document.getElementById('modalEditDesaTitle').textContent = 'Tambah Desa Baru';
            const namaDesaInput = document.getElementById('editModalNamaDesa');
            namaDesaInput.value = '';
            namaDesaInput.removeAttribute('readonly');
            namaDesaInput.classList.remove('bg-light');

            const kecSelect = document.getElementById('editModalNamaKec');
            let defaultKec = 'Lasusua';
            if (typeof currentKec === 'string' && currentKec) {
                const matchedOpt = Array.from(kecSelect.options).find(opt => opt.value.toUpperCase() === currentKec.toUpperCase());
                if (matchedOpt) defaultKec = matchedOpt.value;
            }
            kecSelect.value = defaultKec;

            let defaultLat = '-3.5291';
            let defaultLng = '120.9855';
            if (Array.isArray(KECAMATAN_DATA)) {
                const matchedKec = KECAMATAN_DATA.find(k => (k.nama || '').toUpperCase() === defaultKec.toUpperCase());
                if (matchedKec) {
                    if (matchedKec.lat) defaultLat = matchedKec.lat;
                    if (matchedKec.lng) defaultLng = matchedKec.lng;
                }
            }
            document.getElementById('editModalLat').value = defaultLat;
            document.getElementById('editModalLng').value = defaultLng;

            if (editDesaModal) {
                editDesaModal.show();
                setTimeout(() => namaDesaInput.focus(), 300);
            }
        }

        async function saveDesaModalData(e) {
            if (e) e.preventDefault();

            const namaDesa = document.getElementById('editModalNamaDesa').value.trim();
            const namaKec = document.getElementById('editModalNamaKec').value;
            const lat = parseFloat(document.getElementById('editModalLat').value);
            const lng = parseFloat(document.getElementById('editModalLng').value);

            if (!namaDesa) {
                showAdminAlert('Validasi Data', 'Nama Desa / Kelurahan wajib diisi!', 'warning');
                return;
            }

            const btn = document.getElementById('btnSaveDesaModal') || (e.target ? e.target.querySelector('button[type="submit"]') : null);
            const originalText = btn ? btn.innerHTML : 'Simpan Desa';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';
            }

            try {
                const res = await fetch('/admin/desa/save', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        nama_desa: namaDesa,
                        nama_kec: namaKec,
                        lat: isNaN(lat) ? null : lat,
                        lng: isNaN(lng) ? null : lng
                    })
                });

                const data = await res.json();

                if (res.ok && data.success) {
                    showToast(data.message || 'Desa baru berhasil ditambahkan & disinkronkan ke Portal Desa Madani!');
                    if (editDesaModal) editDesaModal.hide();

                    if (Array.isArray(KECAMATAN_DATA)) {
                        const kecObj = KECAMATAN_DATA.find(k => (k.nama || '').toUpperCase() === namaKec.toUpperCase());
                        if (kecObj) {
                            const list = kecObj.desaList || kecObj.desa_list || (kecObj.desaList = []);
                            const exists = list.some(d => (d.nama || '').toUpperCase() === namaDesa.toUpperCase());
                            if (!exists) {
                                list.push({
                                    nama: namaDesa,
                                    lat: isNaN(lat) ? (kecObj.lat || -3.5291) : lat,
                                    lng: isNaN(lng) ? (kecObj.lng || 120.9855) : lng,
                                    status: 'Berkembang',
                                    ipd: 0
                                });
                            }
                        }
                    }

                    const podesKecEl = document.getElementById('podesSelectKec');
                    const podesDesaEl = document.getElementById('podesSelectDesa');
                    if (podesKecEl && podesDesaEl) {
                        podesKecEl.value = namaKec.toUpperCase();
                        populateDesaSelect();
                        podesDesaEl.value = namaDesa.toUpperCase();
                        currentDesa = namaDesa.toUpperCase();
                        updateActiveDesaBadge();
                        loadPodesTableData();
                    }

                    updateDesaTableRow(data.desa);
                } else {
                    showAdminAlert('Gagal Menyimpan', data.message || 'Gagal menyimpan data desa.', 'danger');
                }
            } catch (err) {
                console.error(err);
                showAdminAlert('Kesalahan Koneksi', 'Terjadi kesalahan koneksi saat menyimpan data desa.', 'danger');
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                }
            }
        }

        function updateDesaTableRow(desa) {
            if (!desa || !desa.nama_desa) return;

            const targetNama = desa.nama_desa.toLowerCase();
            const targetKec = desa.nama_kec.toLowerCase();
            const rows = document.querySelectorAll('.desa-row');
            let found = false;

            rows.forEach(r => {
                const rNama = (r.getAttribute('data-nama') || '').toLowerCase();
                const rKec = (r.getAttribute('data-kecamatan') || '').toLowerCase();
                if (rNama === targetNama && rKec === targetKec) {
                    found = true;
                    r.setAttribute('data-status', desa.status);
                    r.setAttribute('data-komoditas', (desa.komoditas || '').toLowerCase());

                    const cells = r.querySelectorAll('td');
                    if (cells.length >= 8) {
                        cells[3].textContent = Number(desa.ipd).toFixed(1);

                        let badgeClass = 'bg-info-subtle text-info border-info-subtle';
                        if (desa.status === 'Mandiri') {
                            badgeClass = 'bg-success-subtle text-success border-success-subtle';
                        } else if (desa.status === 'Maju') {
                            badgeClass = 'bg-warning-subtle text-warning border-warning-subtle';
                        }
                        cells[4].innerHTML = `<span class="badge ${badgeClass} border rounded-pill px-2.5 py-1 fw-semibold">${desa.status}</span>`;
                        cells[5].textContent = desa.komoditas || '-';
                        cells[6].textContent = desa.faskes || '-';

                        const safeNama = (desa.nama_desa || '').replace(/'/g, "\\'");
                        const safeKec = (desa.nama_kec || '').replace(/'/g, "\\'");
                        const safeKomoditas = (desa.komoditas || '').replace(/'/g, "\\'");
                        const safeFaskes = (desa.faskes || '').replace(/'/g, "\\'");
                        cells[7].innerHTML = `
                            <button type="button" onclick="editDesaData('${safeNama}', '${safeKec}', '${desa.ipd}', '${desa.status}', '${safeKomoditas}', '${safeFaskes}', '${desa.lat}', '${desa.lng}')" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1 fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 11.5px;" title="Edit Profil Desa">
                                <i class="bi bi-pencil-square"></i>
                                <span>Edit</span>
                            </button>
                        `;
                    }
                }
            });

            document.querySelectorAll('.desa-card-col').forEach(card => {
                const cNama = (card.getAttribute('data-nama') || '').toLowerCase();
                const cKec = (card.getAttribute('data-kecamatan') || '').toLowerCase();
                if (cNama === targetNama && cKec === targetKec) {
                    card.setAttribute('data-status', desa.status);
                    card.setAttribute('data-komoditas', (desa.komoditas || '').toLowerCase());
                    const komEl = card.querySelector('.desa-card-komoditas');
                    if (komEl) komEl.textContent = desa.komoditas || '-';
                    const faskesEl = card.querySelector('.desa-card-faskes');
                    if (faskesEl) faskesEl.textContent = desa.faskes || '-';
                    const barEl = card.querySelector('.desa-ipd-bar');
                    if (barEl) {
                        barEl.style.width = `${Math.min(100, Math.max(5, Number(desa.ipd || 70)))}%`;
                        barEl.style.backgroundColor = desa.status === 'Mandiri' ? '#10b981' : (desa.status === 'Maju' ? '#f59e0b' : '#0ea5e9');
                    }
                    const btn = card.querySelector('button[onclick^="editDesaData"]');
                    if (btn) {
                        const safeNama = (desa.nama_desa || '').replace(/'/g, "\\'");
                        const safeKec = (desa.nama_kec || '').replace(/'/g, "\\'");
                        const safeKomoditas = (desa.komoditas || '').replace(/'/g, "\\'");
                        const safeFaskes = (desa.faskes || '').replace(/'/g, "\\'");
                        btn.setAttribute('onclick', `editDesaData('${safeNama}', '${safeKec}', '${desa.ipd}', '${desa.status}', '${safeKomoditas}', '${safeFaskes}', '${desa.lat}', '${desa.lng}')`);
                    }
                }
            });

            if (found && Array.isArray(FLAT_DESA_DATA)) {
                const idx = FLAT_DESA_DATA.findIndex(item =>
                    (item.nama_desa || '').toLowerCase() === targetNama &&
                    (item.nama_kec || '').toLowerCase() === targetKec
                );
                if (idx >= 0) {
                    FLAT_DESA_DATA[idx] = {
                        ...FLAT_DESA_DATA[idx],
                        ipd: Number(desa.ipd || FLAT_DESA_DATA[idx].ipd),
                        status: desa.status || FLAT_DESA_DATA[idx].status,
                        komoditas: desa.komoditas || FLAT_DESA_DATA[idx].komoditas,
                        faskes: desa.faskes || FLAT_DESA_DATA[idx].faskes,
                        lat: desa.lat ?? FLAT_DESA_DATA[idx].lat,
                        lng: desa.lng ?? FLAT_DESA_DATA[idx].lng,
                    };
                    refreshOverviewDashboard();
                }
            }

            if (!found) {
                // Desa baru ditambahkan: muat ulang halaman setelah notifikasi agar agregat & statistik ter-update
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            }
        }

        function setKecamatanViewMode(mode) {
            const gridEl = document.getElementById('kecGridContainer');
            const tableEl = document.getElementById('kecTableContainer');
            const btnCards = document.getElementById('btnKecViewCards');
            const btnTable = document.getElementById('btnKecViewTable');
            if (!gridEl || !tableEl || !btnCards || !btnTable) return;

            if (mode === 'table') {
                gridEl.style.display = 'none';
                tableEl.style.display = 'block';
                btnTable.className = 'btn btn-view-tab active';
                btnCards.className = 'btn btn-view-tab';
            } else {
                tableEl.style.display = 'none';
                gridEl.style.display = '';
                btnCards.className = 'btn btn-view-tab active';
                btnTable.className = 'btn btn-view-tab';
            }
        }

        function switchKecEditorTab(tabKey) {
            const panes = {
                identitas: 'kecEditorTabIdentitas',
                komoditas: 'kecEditorTabKomoditas',
                populasi: 'kecEditorTabPopulasi'
            };
            Object.keys(panes).forEach(k => {
                const el = document.getElementById(panes[k]);
                const btn = document.getElementById('kecEdTabBtn-' + k);
                if (el) {
                    el.style.display = (k === tabKey) ? 'block' : 'none';
                }
                if (btn) {
                    btn.className = (k === tabKey)
                        ? 'btn btn-sm btn-emerald rounded-pill px-3 py-1.5 fw-bold d-flex align-items-center gap-1.5'
                        : 'btn btn-sm btn-light border text-secondary rounded-pill px-3 py-1.5 fw-bold d-flex align-items-center gap-1.5';
                }
            });
        }

        function toggleManualFotoPath() {
            const wrap = document.getElementById('kecManualFotoPathWrap');
            if (!wrap) return;
            wrap.style.display = (wrap.style.display === 'none' || !wrap.style.display) ? 'block' : 'none';
        }

        function updateKecLiveCardPreview() {
            const namaRaw = (document.getElementById('editKecNama')?.value || '').trim() || 'KECAMATAN';
            const popVal = parseInt(document.getElementById('editKecPendudukTotal')?.value || '0', 10) || 0;
            const tagVal = (document.getElementById('editKecTag')?.value || '').trim() || 'Potensi Wilayah';

            const titleContainer = document.getElementById('editKecPreviewVerticalTitle');
            if (titleContainer) {
                const words = namaRaw.toUpperCase().split(/\s+/).filter(Boolean);
                titleContainer.innerHTML = words.map(w => {
                    const letters = w.split('').map(ch => `<span>${escapeAdminHtml(ch)}</span>`).join('');
                    return `<div class="d-flex flex-column align-items-center">${letters}</div>`;
                }).join('');
            }

            const popEl = document.getElementById('editKecPreviewPop');
            if (popEl) {
                popEl.textContent = `${popVal.toLocaleString('id-ID')} PENDUDUK`;
            }

            const tagEl = document.getElementById('editKecPreviewTag');
            if (tagEl) {
                tagEl.textContent = tagVal;
            }
        }

        function renderKecProdukChipPreview() {
            const raw = document.getElementById('editKecProdukUnggulan')?.value || '';
            const wrap = document.getElementById('editKecProdukChipPreview');
            if (!wrap) return;
            const items = raw.split(',').map(s => s.trim()).filter(Boolean);
            if (!items.length) {
                wrap.innerHTML = '<span class="text-muted" style="font-size: 11px;">Belum ada produk unggulan tertulis.</span>';
                return;
            }
            wrap.innerHTML = items.map(item => `
                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 11px;">
                    <i class="bi bi-dot me-0.5"></i>${escapeAdminHtml(item)}
                </span>
            `).join('');
        }

        function filterKecamatanTable() {
            const inputEl = document.getElementById('inputSearchKecamatan');
            const searchVal = inputEl ? inputEl.value.toLowerCase().trim() : '';
            const filterItems = (selector) => {
                let count = 0;
                document.querySelectorAll(selector).forEach(el => {
                    const nama = el.getAttribute('data-nama') || '';
                    const kode = el.getAttribute('data-kode') || '';
                    const komoditas = el.getAttribute('data-komoditas') || '';
                    const matches = !searchVal || nama.includes(searchVal) || kode.includes(searchVal) || komoditas.includes(searchVal);
                    el.style.display = matches ? '' : 'none';
                    if (matches) count++;
                });
                return count;
            };

            const cardVisible = filterItems('.kec-card-col');
            filterItems('.kec-master-row');

            const countText = document.getElementById('kecTableCountText');
            if (countText) {
                countText.innerHTML = `Menampilkan <strong>${cardVisible}</strong> dari <strong>${KECAMATAN_DATA.length}</strong> Kecamatan beserta foto kartu, populasi, komoditas, dan metrik <code>/portal/agregat</code>`;
            }
        }

        function updateKecFotoPreviewPath(path) {
            const img = document.getElementById('editKecFotoPreview');
            if (!img) return;
            img.src = (path && path.trim()) ? path.trim() : '/images/jadesta/kebun_kakao_totallang.jpg';
        }

        function selectKecamatanGalleryPhoto(path) {
            if (!path) return;
            const pathInput = document.getElementById('editKecFoto');
            const fileInput = document.getElementById('editKecFotoFile');
            const labelEl = document.getElementById('editKecPreviewLabel');
            if (fileInput) fileInput.value = '';
            if (pathInput) pathInput.value = path;
            if (labelEl) labelEl.textContent = path.split('/').pop();
            updateKecFotoPreviewPath(path);
        }

        function previewKecamatanPhoto(input) {
            const file = input && input.files ? input.files[0] : null;
            const img = document.getElementById('editKecFotoPreview');
            const label = document.getElementById('editKecPreviewLabel');
            if (!file || !img) return;
            const objectUrl = URL.createObjectURL(file);
            img.src = objectUrl;
            if (label) label.textContent = 'File baru: ' + file.name;
        }

        function recalcKecPendudukTotal() {
            const l = parseInt(document.getElementById('editKecPendudukL')?.value || '0', 10) || 0;
            const p = parseInt(document.getElementById('editKecPendudukP')?.value || '0', 10) || 0;
            const totEl = document.getElementById('editKecPendudukTotal');
            if (totEl) {
                totEl.value = String(l + p);
            }
            updateKecLiveCardPreview();
        }

        function openKecamatanEditorView() {
            const dirView = document.getElementById('kecDirectoryView');
            const edView = document.getElementById('kecEditorView');
            if (dirView) dirView.style.display = 'none';
            if (edView) edView.style.display = 'block';
            switchKecEditorTab('identitas');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function closeKecamatanEditor() {
            const dirView = document.getElementById('kecDirectoryView');
            const edView = document.getElementById('kecEditorView');
            const manualWrap = document.getElementById('kecManualFotoPathWrap');
            if (edView) edView.style.display = 'none';
            if (dirView) dirView.style.display = 'block';
            if (manualWrap) manualWrap.style.display = 'none';
        }

        function openNewKecamatanModal() {
            switchAdminTab('kecamatan', true);
            document.getElementById('modalEditKecamatanTitle').textContent = 'Tambah Kecamatan Baru';
            document.getElementById('editKecOriginalNama').value = '';
            const namaInput = document.getElementById('editKecNama');
            namaInput.value = '';
            document.getElementById('editKecKode').value = '';
            document.getElementById('editKecTag').value = '';
            document.getElementById('editKecIpd').value = '70.0';
            document.getElementById('editKecStatusIpd').value = 'Maju';
            document.getElementById('editKecDesaCount').value = '0';
            document.getElementById('editKecKomoditasDominan').value = '';
            document.getElementById('editKecKomoditas').value = '';
            document.getElementById('editKecPotensi').value = '';
            document.getElementById('editKecOdtw').value = '';
            document.getElementById('editKecProdukUnggulan').value = '';
            document.getElementById('editKecProdukDesaCount').value = '0';
            document.getElementById('editKecPendudukL').value = '0';
            document.getElementById('editKecPendudukP').value = '0';
            document.getElementById('editKecPendudukTotal').value = '0';
            document.getElementById('editKecImk').value = '0';
            document.getElementById('editKecBumdes').value = '0';
            document.getElementById('editKecSekolah').value = '0';
            document.getElementById('editKecFaskes').value = '0';
            document.getElementById('editKecPlnKk').value = '0';
            document.getElementById('editKecLat').value = '-3.5291';
            document.getElementById('editKecLng').value = '120.9855';

            const idxEl = document.getElementById('editKecPreviewIndex');
            if (idxEl) idxEl.textContent = String((KECAMATAN_DATA?.length || 15) + 1).padStart(2, '0');

            const defaultImg = '/images/jadesta/kebun_kakao_totallang.jpg';
            document.getElementById('editKecFoto').value = defaultImg;
            const fileEl = document.getElementById('editKecFotoFile');
            if (fileEl) fileEl.value = '';
            const galEl = document.getElementById('editKecFotoGallery');
            if (galEl) galEl.value = '';
            const labelEl = document.getElementById('editKecPreviewLabel');
            if (labelEl) labelEl.textContent = 'Default foto wilayah baru';
            updateKecFotoPreviewPath(defaultImg);
            updateKecLiveCardPreview();
            renderKecProdukChipPreview();
            openKecamatanEditorView();
            setTimeout(() => namaInput.focus(), 120);
        }

        function editKecamatanFromRow(btn) {
            const container = btn ? btn.closest('.kec-card-col, tr') : null;
            if (!container) return;
            let kec = {};
            try {
                kec = JSON.parse(container.getAttribute('data-kec-json') || '{}');
            } catch (err) {
                console.error(err);
                return;
            }
            const cardIdx = container.getAttribute('data-index') || '1';
            switchAdminTab('kecamatan', true);

            const nama = kec.nama || '';
            document.getElementById('modalEditKecamatanTitle').textContent = 'Edit Kecamatan: ' + nama;
            document.getElementById('editKecOriginalNama').value = nama;
            const namaInput = document.getElementById('editKecNama');
            namaInput.value = nama;
            document.getElementById('editKecKode').value = kec.kode || '';
            document.getElementById('editKecTag').value = kec.tag || '';
            document.getElementById('editKecIpd').value = kec.ipd ?? '70.0';
            document.getElementById('editKecStatusIpd').value = kec.status_ipd || 'Maju';
            document.getElementById('editKecDesaCount').value = kec.desa_count ?? (Array.isArray(kec.desaList) ? kec.desaList.length : 0);
            document.getElementById('editKecKomoditasDominan').value = kec.komoditas_dominan || kec.komoditas || '';
            document.getElementById('editKecKomoditas').value = kec.komoditas || '';
            document.getElementById('editKecPotensi').value = kec.potensi_utama || '';
            document.getElementById('editKecOdtw').value = kec.odtw || '';
            document.getElementById('editKecProdukUnggulan').value = kec.produk_unggulan || '';
            document.getElementById('editKecProdukDesaCount').value = kec.produk_unggulan_desa_count ?? 0;
            document.getElementById('editKecPendudukL').value = kec.penduduk_l ?? 0;
            document.getElementById('editKecPendudukP').value = kec.penduduk_p ?? 0;
            document.getElementById('editKecPendudukTotal').value = kec.penduduk_total ?? ((Number(kec.penduduk_l) || 0) + (Number(kec.penduduk_p) || 0));
            document.getElementById('editKecImk').value = kec.imk ?? 0;
            document.getElementById('editKecBumdes').value = kec.bumdes ?? 0;
            document.getElementById('editKecSekolah').value = kec.total_sekolah ?? 0;
            document.getElementById('editKecFaskes').value = kec.total_faskes ?? 0;
            document.getElementById('editKecPlnKk').value = kec.pln_kk ?? 0;
            document.getElementById('editKecLat').value = kec.lat ?? '-3.5291';
            document.getElementById('editKecLng').value = kec.lng ?? '120.9855';

            const idxEl = document.getElementById('editKecPreviewIndex');
            if (idxEl) idxEl.textContent = String(kec.portal_order || cardIdx).padStart(2, '0');

            const fotoPath = kec.foto || '/images/jadesta/kebun_kakao_totallang.jpg';
            document.getElementById('editKecFoto').value = fotoPath;
            const fileEl = document.getElementById('editKecFotoFile');
            if (fileEl) fileEl.value = '';
            const galEl = document.getElementById('editKecFotoGallery');
            if (galEl) {
                const matchedOpt = Array.from(galEl.options).find(opt => opt.value === fotoPath);
                galEl.value = matchedOpt ? fotoPath : '';
            }
            const labelEl = document.getElementById('editKecPreviewLabel');
            if (labelEl) labelEl.textContent = fotoPath ? fotoPath.split('/').pop() : 'Preview Kartu';

            updateKecFotoPreviewPath(fotoPath);
            updateKecLiveCardPreview();
            renderKecProdukChipPreview();
            openKecamatanEditorView();
            setTimeout(() => namaInput.focus(), 120);
        }

        async function saveKecamatanModalData(e) {
            if (e) e.preventDefault();

            const originalNama = document.getElementById('editKecOriginalNama').value.trim();
            const nama = document.getElementById('editKecNama').value.trim();
            const ipd = parseFloat(document.getElementById('editKecIpd').value);

            if (!nama) {
                switchKecEditorTab('identitas');
                document.getElementById('editKecNama')?.focus();
                alert('Nama Kecamatan wajib diisi!');
                return;
            }
            if (isNaN(ipd) || ipd < 0 || ipd > 100) {
                switchKecEditorTab('identitas');
                document.getElementById('editKecIpd')?.focus();
                alert('Skor IPD harus berupa angka antara 0 hingga 100.');
                return;
            }

            const formData = new FormData();
            if (originalNama) formData.append('original_nama', originalNama);
            formData.append('nama', nama);
            formData.append('kode', document.getElementById('editKecKode').value.trim());
            formData.append('tag', document.getElementById('editKecTag').value.trim());
            formData.append('foto', document.getElementById('editKecFoto').value.trim());
            formData.append('ipd', String(ipd));
            formData.append('status_ipd', document.getElementById('editKecStatusIpd').value);
            formData.append('desa_count', document.getElementById('editKecDesaCount').value || '0');
            formData.append('komoditas_dominan', document.getElementById('editKecKomoditasDominan').value.trim());
            formData.append('komoditas', document.getElementById('editKecKomoditas').value.trim());
            formData.append('potensi_utama', document.getElementById('editKecPotensi').value.trim());
            formData.append('odtw', document.getElementById('editKecOdtw').value.trim());
            formData.append('produk_unggulan', document.getElementById('editKecProdukUnggulan').value.trim());
            formData.append('produk_unggulan_desa_count', document.getElementById('editKecProdukDesaCount').value || '0');
            formData.append('penduduk_l', document.getElementById('editKecPendudukL').value || '0');
            formData.append('penduduk_p', document.getElementById('editKecPendudukP').value || '0');
            formData.append('penduduk_total', document.getElementById('editKecPendudukTotal').value || '0');
            formData.append('imk', document.getElementById('editKecImk').value || '0');
            formData.append('bumdes', document.getElementById('editKecBumdes').value || '0');
            formData.append('total_sekolah', document.getElementById('editKecSekolah').value || '0');
            formData.append('total_faskes', document.getElementById('editKecFaskes').value || '0');
            formData.append('pln_kk', document.getElementById('editKecPlnKk').value || '0');

            const latVal = document.getElementById('editKecLat').value.trim();
            const lngVal = document.getElementById('editKecLng').value.trim();
            if (latVal !== '') formData.append('lat', latVal);
            if (lngVal !== '') formData.append('lng', lngVal);

            const fotoFileInput = document.getElementById('editKecFotoFile');
            if (fotoFileInput && fotoFileInput.files && fotoFileInput.files[0]) {
                formData.append('foto_file', fotoFileInput.files[0]);
            }

            const btn = document.getElementById('btnSaveKecamatanModal');
            const originalText = btn ? btn.innerHTML : 'Simpan Kecamatan & Foto';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';
            }

            try {
                const res = await fetch('/admin/kecamatan/save', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: formData
                });

                const data = await res.json();

                if (res.ok && data.success) {
                    showToast(data.message || 'Data Kecamatan berhasil disimpan!');
                    syncKecamatanUiAfterSave(data.mode, data.old_nama || originalNama, data.kecamatan, data.total_kecamatan);
                    closeKecamatanEditor();
                } else {
                    alert(data.message || 'Gagal menyimpan data Kecamatan.');
                }
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan koneksi saat menyimpan data Kecamatan.');
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                }
            }
        }

        function escapeAdminHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function renderKecamatanGridCardInnerHtml(kec) {
            const kecDesaCount = kec.desa_count ?? (Array.isArray(kec.desaList) ? kec.desaList.length : 0);
            const kecStatus = kec.status_ipd || 'Maju';
            const statusBadge = kecStatus === 'Mandiri'
                ? 'bg-success text-white'
                : (kecStatus === 'Maju' ? 'bg-warning text-dark' : 'bg-info text-dark');
            const fotoUrl = kec.foto || '/images/jadesta/kebun_kakao_totallang.jpg';
            const popTotal = Number(kec.penduduk_total || 0);
            const komDom = kec.komoditas_dominan || kec.komoditas || '-';

            return `
                <div class="bento-card overflow-hidden h-100 d-flex flex-column">
                    <div class="position-relative" style="height: 158px; background: #0f172a;">
                        <img src="${escapeAdminHtml(fotoUrl)}" alt="Foto ${escapeAdminHtml(kec.nama)}" class="w-100 h-100 object-fit-cover" onerror="this.src='/images/jadesta/kebun_kakao_totallang.jpg'">
                        <div class="position-absolute inset-0 w-100 h-100 top-0 start-0" style="background: linear-gradient(to top, rgba(15, 23, 42, 0.90) 0%, rgba(15, 23, 42, 0.20) 55%, rgba(15, 23, 42, 0.40) 100%);"></div>
                        <div class="position-absolute top-0 start-0 end-0 p-2.5 d-flex align-items-center justify-content-between">
                            <span class="badge bg-dark bg-opacity-75 text-white border border-white border-opacity-25 rounded-pill font-mono-num" style="font-size: 10px;">${escapeAdminHtml(kec.kode || '-')}</span>
                            <span class="badge ${statusBadge} rounded-pill fw-bold" style="font-size: 10px;">${escapeAdminHtml(kecStatus)}</span>
                        </div>
                        <div class="position-absolute bottom-0 start-0 end-0 p-3">
                            <div class="d-flex align-items-end justify-content-between gap-2">
                                <div class="min-w-0">
                                    <h6 class="fw-bold text-white mb-0 text-truncate">${escapeAdminHtml(kec.nama)}</h6>
                                    <div class="text-white-50 text-truncate" style="font-size: 11px;">${escapeAdminHtml(kec.tag || '-')}</div>
                                </div>
                                <span class="badge text-white font-mono-num flex-shrink-0" style="background: rgba(15, 23, 42, 0.68); border: 1px solid rgba(255, 255, 255, 0.28); font-size: 10px;">IPD ${Number(kec.ipd || 70).toFixed(1)}</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between gap-2.5 bg-white">
                        <div>
                            <div class="row g-1.5 text-center bg-light rounded-3 p-2 mb-2.5 border">
                                <div class="col-4 border-end">
                                    <div class="text-muted text-uppercase" style="font-size: 9px; letter-spacing: 0.4px;">Penduduk</div>
                                    <div class="fw-bold text-dark font-mono-num" style="font-size: 12px;">${popTotal.toLocaleString('id-ID')} <span class="fw-normal text-muted" style="font-size: 10px;">Jiwa</span></div>
                                </div>
                                <div class="col-4 border-end">
                                    <div class="text-muted text-uppercase" style="font-size: 9px; letter-spacing: 0.4px;">Desa</div>
                                    <div class="fw-bold text-dark font-mono-num" style="font-size: 12px;">${kecDesaCount}</div>
                                </div>
                                <div class="col-4">
                                    <div class="text-muted text-uppercase" style="font-size: 9px; letter-spacing: 0.4px;">IMK</div>
                                    <div class="fw-bold text-success font-mono-num" style="font-size: 12px;">${Number(kec.imk || 0).toLocaleString('id-ID')}</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-1.5 mb-1">
                                <i class="bi bi-flower2 text-success flex-shrink-0" style="font-size: 12px;"></i>
                                <span class="fw-semibold text-dark text-truncate" style="font-size: 11.5px;">${escapeAdminHtml(komDom)}</span>
                            </div>
                            <div class="text-muted font-mono-num text-truncate" style="font-size: 10.5px;">
                                BUMDes ${Number(kec.bumdes || 0)} &bull; Sekolah ${Number(kec.total_sekolah || 0)} &bull; PLN ${Number(kec.pln_kk || 0).toLocaleString('id-ID')} KK
                            </div>
                        </div>
                        <button type="button" onclick="editKecamatanFromRow(this)" class="btn btn-sm btn-outline-success w-100 rounded-pill fw-bold py-1.5 d-flex align-items-center justify-content-center gap-1.5" style="font-size: 11.5px;">
                            <i class="bi bi-pencil-square"></i>
                            <span>Edit Konten &amp; Foto</span>
                        </button>
                    </div>
                </div>
            `;
        }

        function renderKecamatanMasterRowCells(kec, rowNum) {
            const kecDesaCount = kec.desa_count ?? (Array.isArray(kec.desaList) ? kec.desaList.length : 0);
            const kecStatus = kec.status_ipd || 'Maju';
            const badgeClass = kecStatus === 'Mandiri'
                ? 'bg-success-subtle text-success border-success-subtle'
                : (kecStatus === 'Maju' ? 'bg-warning-subtle text-warning border-warning-subtle' : 'bg-info-subtle text-info border-info-subtle');
            const fotoUrl = kec.foto || '/images/jadesta/kebun_kakao_totallang.jpg';
            const popTotal = Number(kec.penduduk_total || 0);
            const komDom = kec.komoditas_dominan || kec.komoditas || '-';

            return `
                <td class="px-3 text-muted font-mono-num">${rowNum}</td>
                <td>
                    <div class="d-flex align-items-center gap-2.5 py-1">
                        <img src="${escapeAdminHtml(fotoUrl)}" alt="Foto ${escapeAdminHtml(kec.nama)}" class="rounded-2 border object-fit-cover flex-shrink-0" style="width: 40px; height: 48px;" onerror="this.src='/images/jadesta/kebun_kakao_totallang.jpg'">
                        <div>
                            <div class="fw-bold text-dark">${escapeAdminHtml(kec.nama)}</div>
                            <div class="font-mono-num text-muted" style="font-size: 10.5px;">${escapeAdminHtml(kec.kode || '-')}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="fw-bold font-mono-num text-dark">${popTotal.toLocaleString('id-ID')} Jiwa</div>
                    <div class="text-muted" style="font-size: 11px;">${kecDesaCount} Desa/Kelurahan</div>
                </td>
                <td style="max-width: 240px;">
                    <div class="fw-semibold text-dark text-truncate">${escapeAdminHtml(komDom)}</div>
                    <div class="text-muted text-truncate" style="font-size: 10.5px;">${escapeAdminHtml(kec.tag || '-')}</div>
                </td>
                <td>
                    <span class="fw-bold font-mono-num text-success me-1">${Number(kec.ipd || 70).toFixed(1)}</span>
                    <span class="badge ${badgeClass} border rounded-pill">${escapeAdminHtml(kecStatus)}</span>
                </td>
                <td class="text-center">
                    <button type="button" onclick="editKecamatanFromRow(this)" class="btn btn-sm btn-emerald px-2.5 py-1 rounded-pill" style="font-size: 11.5px;">
                        <i class="bi bi-pencil-square me-1"></i>Edit
                    </button>
                </td>
            `;
        }

        function syncKecamatanUiAfterSave(mode, oldNama, kec, totalKecamatan) {
            if (!kec || !kec.nama) return;

            const newNama = kec.nama;
            const prevNamaUpper = (oldNama || '').toUpperCase();
            const newNamaUpper = newNama.toUpperCase();
            const kecJsonStr = JSON.stringify(kec);
            const komSearch = `${kec.komoditas_dominan || ''} ${kec.komoditas || ''} ${kec.produk_unggulan || ''}`.toLowerCase();

            // 1. Update in-memory KECAMATAN_DATA
            if (Array.isArray(KECAMATAN_DATA)) {
                if (mode === 'edit') {
                    const targetIdx = KECAMATAN_DATA.findIndex(item => (item.nama || '').toUpperCase() === prevNamaUpper);
                    if (targetIdx !== -1) {
                        KECAMATAN_DATA[targetIdx] = kec;
                    } else {
                        KECAMATAN_DATA.push(kec);
                    }
                } else {
                    KECAMATAN_DATA.push(kec);
                }
            }

            // 2. Sync <select> dropdowns across Admin tabs
            const syncSelectOption = (selectId, useUpperVal) => {
                const sel = document.getElementById(selectId);
                if (!sel) return;
                const oldVal = useUpperVal ? prevNamaUpper : (oldNama || '');
                const newVal = useUpperVal ? newNamaUpper : newNama;
                let matched = false;
                Array.from(sel.options).forEach(opt => {
                    if (opt.value && opt.value.toUpperCase() === oldVal.toUpperCase() && mode === 'edit') {
                        opt.value = newVal;
                        opt.textContent = newNama;
                        matched = true;
                    }
                });
                if (!matched) {
                    const opt = document.createElement('option');
                    opt.value = newVal;
                    opt.textContent = newNama;
                    sel.appendChild(opt);
                }
                if (selectId === 'selectFilterKecamatan' && sel.options[0]) {
                    sel.options[0].textContent = `Semua Kecamatan (${totalKecamatan || KECAMATAN_DATA.length})`;
                }
            };
            syncSelectOption('podesSelectKec', true);
            syncSelectOption('selectFilterKecamatan', false);
            syncSelectOption('editModalNamaKec', false);

            if (mode === 'edit' && currentKec === prevNamaUpper) {
                currentKec = newNamaUpper;
            }

            // 3A. Update Visual Card Grid item or append new card
            const gridContainer = document.getElementById('kecGridContainer');
            if (gridContainer) {
                let updatedCard = false;
                if (mode === 'edit') {
                    gridContainer.querySelectorAll('.kec-card-col').forEach(cardEl => {
                        if ((cardEl.getAttribute('data-nama') || '').toUpperCase() === prevNamaUpper) {
                            updatedCard = true;
                            cardEl.setAttribute('data-nama', newNama.toLowerCase());
                            cardEl.setAttribute('data-kode', (kec.kode || '').toLowerCase());
                            cardEl.setAttribute('data-komoditas', komSearch);
                            cardEl.setAttribute('data-kec-json', kecJsonStr);
                            cardEl.innerHTML = renderKecamatanGridCardInnerHtml(kec);
                        }
                    });
                }
                if (!updatedCard) {
                    const col = document.createElement('div');
                    col.className = 'col-12 col-sm-6 col-xl-4 col-xxl-3 kec-card-col';
                    col.setAttribute('data-index', String(gridContainer.querySelectorAll('.kec-card-col').length + 1));
                    col.setAttribute('data-nama', newNama.toLowerCase());
                    col.setAttribute('data-kode', (kec.kode || '').toLowerCase());
                    col.setAttribute('data-komoditas', komSearch);
                    col.setAttribute('data-kec-json', kecJsonStr);
                    col.innerHTML = renderKecamatanGridCardInnerHtml(kec);
                    gridContainer.appendChild(col);
                }
            }

            // 3B. Update Master Kecamatan compact table row or append
            const tbodyMaster = document.getElementById('tbodyKecamatanMaster');
            if (tbodyMaster) {
                let updatedMaster = false;
                if (mode === 'edit') {
                    tbodyMaster.querySelectorAll('.kec-master-row').forEach((tr, rowIdx) => {
                        if ((tr.getAttribute('data-nama') || '').toUpperCase() === prevNamaUpper) {
                            updatedMaster = true;
                            tr.setAttribute('data-nama', newNama.toLowerCase());
                            tr.setAttribute('data-kode', (kec.kode || '').toLowerCase());
                            tr.setAttribute('data-komoditas', komSearch);
                            tr.setAttribute('data-kec-json', kecJsonStr);
                            tr.innerHTML = renderKecamatanMasterRowCells(kec, rowIdx + 1);
                        }
                    });
                }

                if (!updatedMaster) {
                    const tr = document.createElement('tr');
                    tr.className = 'kec-master-row';
                    tr.setAttribute('data-index', String(tbodyMaster.querySelectorAll('.kec-master-row').length + 1));
                    tr.setAttribute('data-nama', newNama.toLowerCase());
                    tr.setAttribute('data-kode', (kec.kode || '').toLowerCase());
                    tr.setAttribute('data-komoditas', komSearch);
                    tr.setAttribute('data-kec-json', kecJsonStr);
                    const rowNum = tbodyMaster.querySelectorAll('.kec-master-row').length + 1;
                    tr.innerHTML = renderKecamatanMasterRowCells(kec, rowNum);
                    tbodyMaster.appendChild(tr);
                }
            }

            // 4. Update Spatial Kecamatan table row or append
            const tbodySpatial = document.getElementById('tbodySpatialKecamatan');
            if (tbodySpatial) {
                let updatedSpatial = false;
                if (mode === 'edit') {
                    tbodySpatial.querySelectorAll('.kec-spatial-row').forEach(tr => {
                        if ((tr.getAttribute('data-nama') || '').toUpperCase() === prevNamaUpper) {
                            updatedSpatial = true;
                            tr.setAttribute('data-nama', newNama.toLowerCase());
                            tr.setAttribute('data-kec-json', kecJsonStr);
                            const cells = tr.querySelectorAll('td');
                            if (cells.length >= 3) {
                                cells[0].textContent = newNama;
                                cells[1].textContent = kec.lat ?? '-';
                                cells[2].textContent = kec.lng ?? '-';
                            }
                        }
                    });
                }
                if (!updatedSpatial) {
                    const tr = document.createElement('tr');
                    tr.className = 'kec-spatial-row';
                    tr.setAttribute('data-nama', newNama.toLowerCase());
                    tr.setAttribute('data-kec-json', kecJsonStr);
                    tr.innerHTML = `
                        <td class="fw-bold text-dark">${escapeAdminHtml(newNama)}</td>
                        <td class="font-mono-num text-muted">${escapeAdminHtml(kec.lat ?? '-')}</td>
                        <td class="font-mono-num text-muted">${escapeAdminHtml(kec.lng ?? '-')}</td>
                        <td class="text-center"><span class="badge bg-success-subtle text-success rounded-pill">Aktif di Peta</span></td>
                        <td class="text-center">
                            <button type="button" onclick="editKecamatanFromRow(this)" class="btn btn-sm btn-light border text-muted px-2 py-0 rounded-pill" style="font-size: 10.5px;" title="Edit Nama & Koordinat Kecamatan">
                                <i class="bi bi-pencil me-1"></i>Edit
                            </button>
                        </td>
                    `;
                    tbodySpatial.appendChild(tr);
                }
            }

            // 5. Propagate rename across rendered Desa Master rows and cards
            if (mode === 'edit' && oldNama && prevNamaUpper !== newNamaUpper) {
                document.querySelectorAll('.desa-row').forEach(tr => {
                    if ((tr.getAttribute('data-kecamatan') || '').toUpperCase() === prevNamaUpper) {
                        tr.setAttribute('data-kecamatan', newNama);
                        const cells = tr.querySelectorAll('td');
                        if (cells.length >= 8) {
                            cells[2].textContent = newNama;
                            const btn = cells[7].querySelector('button');
                            if (btn && btn.getAttribute('onclick')) {
                                const updatedOnclick = btn.getAttribute('onclick').replace(`'${oldNama}'`, `'${newNama.replace(/'/g, "\\'")}'`);
                                btn.setAttribute('onclick', updatedOnclick);
                            }
                        }
                    }
                });
                document.querySelectorAll('.desa-card-col').forEach(card => {
                    if ((card.getAttribute('data-kecamatan') || '').toUpperCase() === prevNamaUpper) {
                        card.setAttribute('data-kecamatan', newNama);
                        const kecLabel = card.querySelector('.text-muted.text-truncate');
                        if (kecLabel) {
                            kecLabel.textContent = 'Kec. ' + newNama;
                        }
                        const btn = card.querySelector('button[onclick^="editDesaData"]');
                        if (btn && btn.getAttribute('onclick')) {
                            const updatedOnclick = btn.getAttribute('onclick').replace(`'${oldNama}'`, `'${newNama.replace(/'/g, "\\'")}'`);
                            btn.setAttribute('onclick', updatedOnclick);
                        }
                    }
                });
            }

            // 6. Add newly uploaded image path into gallery dropdown if not listed
            if (kec.foto) {
                const galEl = document.getElementById('editKecFotoGallery');
                if (galEl && !Array.from(galEl.options).some(opt => opt.value === kec.foto)) {
                    const opt = document.createElement('option');
                    opt.value = kec.foto;
                    opt.textContent = kec.foto.split('/').pop();
                    galEl.appendChild(opt);
                }
            }

            // 7. Update counters & Overview dashboard charts
            if (mode === 'edit' && oldNama && prevNamaUpper !== newNamaUpper && Array.isArray(FLAT_DESA_DATA)) {
                FLAT_DESA_DATA.forEach(item => {
                    if ((item.nama_kec || '').toUpperCase() === prevNamaUpper) {
                        item.nama_kec = newNama;
                    }
                });
            }
            const finalCount = totalKecamatan || (Array.isArray(KECAMATAN_DATA) ? KECAMATAN_DATA.length : 15);
            ['overviewTotalKecamatan', 'masterKecCountSubtitle', 'subTabKecCount', 'spatialKecCountSubtitle', 'kecHeaderCount'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.textContent = String(finalCount);
            });
            filterKecamatanTable();
            refreshOverviewDashboard();
        }

        function openNewUserModal() {
            if (newUserModal) newUserModal.show();
        }

        function exportDataToCSV() {
            const rows = document.querySelectorAll('.desa-row');
            let csv = "No,Nama Desa,Kecamatan,Skor IPD,Status IPD,Komoditas,Fasilitas\n";
            let idx = 1;
            rows.forEach(r => {
                if (r.style.display !== 'none') {
                    const cells = r.querySelectorAll('td');
                    if (cells.length >= 7) {
                        const nama = cells[1].innerText.trim();
                        const kec = cells[2].innerText.trim();
                        const ipd = cells[3].innerText.trim();
                        const st = cells[4].innerText.trim();
                        const komoditas = cells[5].innerText.trim().replace(/,/g, ';');
                        const faskes = cells[6].innerText.trim().replace(/,/g, ';');
                        csv += `${idx},"${nama}","${kec}",${ipd},"${st}","${komoditas}","${faskes}"\n`;
                        idx++;
                    }
                }
            });

            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement("a");
            link.href = URL.createObjectURL(blob);
            link.setAttribute("download", "master_desa_podes_kolaka_utara.csv");
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // =====================================================================
        // RINGKASAN EKSEKUTIF: ANALITIK CHART.JS & MONITORING PRIORITAS DESA
        // =====================================================================
        const IS_OPERATOR_DESA = @json($admin->isOperatorDesa());
        const OPERATOR_DESA_NAME = @json(strtoupper((string) ($admin->desa ?? '')));
        const overviewCharts = { kec: null, status: null, demografi: null, sektor: null };
        let overviewKecMetric = 'ipd';
        let overviewSektorMode = 'komoditas';
        let overviewPriorityMode = 'prioritas';

        function initOverviewDashboard() {
            refreshOverviewDashboard();
        }

        function refreshOverviewDashboard() {
            renderOverviewStatusChart();
            renderOverviewKecChart();
            renderOverviewDemografiChart();
            renderOverviewSektorChart();
            renderOverviewPriorityList();
        }

        function setOverviewKecMetric(metric) {
            overviewKecMetric = metric || 'ipd';
            ['ipd', 'penduduk', 'imk', 'bumdes'].forEach(key => {
                const btn = document.getElementById('ovKecMetric-' + key);
                if (btn) {
                    btn.className = (key === overviewKecMetric) ? 'btn btn-view-tab active' : 'btn btn-view-tab';
                }
            });
            renderOverviewKecChart();
        }

        function renderOverviewKecChart() {
            const canvas = document.getElementById('chartOverviewKecamatan');
            if (!canvas || typeof Chart === 'undefined' || !Array.isArray(KECAMATAN_DATA)) return;

            const metricConfig = {
                ipd: {
                    subtitle: `Peringkat Skor IPD pada ${KECAMATAN_DATA.length} Kecamatan (batas status Mandiri \u2265 70)`,
                    label: 'Skor IPD',
                    getVal: k => Number(k.ipd || 0),
                    format: v => Number(v).toFixed(1),
                    max: 100
                },
                penduduk: {
                    subtitle: `Distribusi jumlah penduduk pada ${KECAMATAN_DATA.length} Kecamatan (PODES 2025)`,
                    label: 'Total Penduduk (Jiwa)',
                    getVal: k => Number(k.penduduk_total || 0),
                    format: v => Number(v).toLocaleString('id-ID') + ' Jiwa',
                    max: undefined
                },
                imk: {
                    subtitle: `Sebaran unit Industri Mikro & Kecil (IMK) per Kecamatan`,
                    label: 'Unit IMK',
                    getVal: k => Number(k.imk || 0),
                    format: v => Number(v).toLocaleString('id-ID') + ' Unit',
                    max: undefined
                },
                bumdes: {
                    subtitle: `Jumlah Badan Usaha Milik Desa (BUMDes) aktif per Kecamatan`,
                    label: 'BUMDes (Unit)',
                    getVal: k => Number(k.bumdes || 0),
                    format: v => Number(v).toLocaleString('id-ID') + ' BUMDes',
                    max: undefined
                }
            };

            const cfg = metricConfig[overviewKecMetric] || metricConfig.ipd;
            const subEl = document.getElementById('overviewKecChartSubtitle');
            if (subEl) subEl.textContent = cfg.subtitle;

            const legendBar = document.getElementById('overviewKecLegendBar');
            if (legendBar) {
                legendBar.style.display = (overviewKecMetric === 'ipd') ? 'flex' : 'none';
            }

            const sorted = [...KECAMATAN_DATA].sort((a, b) => cfg.getVal(b) - cfg.getVal(a));
            const labels = sorted.map(k => k.nama || '-');
            const values = sorted.map(cfg.getVal);
            const colors = sorted.map((k, idx) => {
                if (overviewKecMetric === 'ipd') {
                    const ipdVal = Number(k.ipd || 0);
                    if (ipdVal >= 70) return '#10b981';
                    if (ipdVal >= 50) return '#f59e0b';
                    return '#0ea5e9';
                }
                return idx < 3 ? '#059669' : '#34d399';
            });

            if (overviewCharts.kec) {
                overviewCharts.kec.destroy();
            }

            overviewCharts.kec = new Chart(canvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                        label: cfg.label,
                        data: values,
                        backgroundColor: colors,
                        borderRadius: 6,
                        maxBarThickness: 28
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: ctx => `${cfg.label}: ${cfg.format(ctx.parsed.y)}`
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: {
                                font: { size: 10.5, weight: '600' },
                                color: '#475569',
                                maxRotation: 35,
                                minRotation: 0
                            }
                        },
                        y: {
                            beginAtZero: true,
                            suggestedMax: cfg.max,
                            grid: { color: '#f1f5f9' },
                            ticks: {
                                font: { size: 10.5 },
                                color: '#64748b',
                                callback: v => Number(v).toLocaleString('id-ID')
                            }
                        }
                    }
                }
            });
        }

        function renderOverviewStatusChart() {
            const list = Array.isArray(FLAT_DESA_DATA) ? FLAT_DESA_DATA : [];
            let mandiri = 0;
            let maju = 0;
            let berkembang = 0;
            let ipdSum = 0;

            list.forEach(d => {
                const st = String(d.status || '').toLowerCase();
                if (st.includes('mandiri')) mandiri++;
                else if (st.includes('maju')) maju++;
                else berkembang++;
                ipdSum += Number(d.ipd || 0);
            });

            const total = list.length;
            const avgIpd = total > 0 ? (ipdSum / total) : 0;
            const pct = val => total > 0 ? ((val / total) * 100).toFixed(1).replace('.', ',') : '0,0';

            const setTxt = (id, text) => {
                const el = document.getElementById(id);
                if (el) el.textContent = text;
            };
            setTxt('overviewTotalDesa', String(total));
            setTxt('overviewMandiriCount', String(mandiri));
            setTxt('overviewMajuCount', String(maju));
            setTxt('overviewBerkembangCount', String(berkembang));
            setTxt('overviewDoughnutTotalBadge', `${total} Desa`);
            setTxt('overviewAvgIpdValue', avgIpd.toFixed(1));
            setTxt('overviewDoughnutMandiri', `${mandiri} Desa (${pct(mandiri)}%)`);
            setTxt('overviewDoughnutMaju', `${maju} Desa (${pct(maju)}%)`);
            setTxt('overviewDoughnutBerkembang', `${berkembang} Desa (${pct(berkembang)}%)`);

            const canvas = document.getElementById('chartOverviewStatusDoughnut');
            if (!canvas || typeof Chart === 'undefined') return;

            if (overviewCharts.status) {
                overviewCharts.status.destroy();
            }

            overviewCharts.status = new Chart(canvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Mandiri', 'Maju', 'Berkembang'],
                    datasets: [{
                        data: [mandiri, maju, berkembang],
                        backgroundColor: ['#10b981', '#f59e0b', '#0ea5e9'],
                        borderColor: '#ffffff',
                        borderWidth: 3,
                        hoverOffset: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: ctx => `${ctx.label}: ${ctx.parsed} Desa (${pct(ctx.parsed)}%)`
                            }
                        }
                    }
                }
            });
        }

        function renderOverviewDemografiChart() {
            const list = Array.isArray(KECAMATAN_DATA) ? KECAMATAN_DATA : [];
            const totalPop = list.reduce((acc, k) => acc + Number(k.penduduk_total || (Number(k.penduduk_l || 0) + Number(k.penduduk_p || 0))), 0);
            const badge = document.getElementById('overviewTotalPendudukBadge');
            if (badge) {
                badge.textContent = `${totalPop.toLocaleString('id-ID')} Jiwa`;
            }

            const canvas = document.getElementById('chartOverviewDemografi');
            if (!canvas || typeof Chart === 'undefined') return;

            const sorted = [...list].sort((a, b) => Number(b.penduduk_total || 0) - Number(a.penduduk_total || 0));
            const labels = sorted.map(k => k.nama || '-');
            const dataL = sorted.map(k => Number(k.penduduk_l || 0));
            const dataP = sorted.map(k => Number(k.penduduk_p || 0));

            if (overviewCharts.demografi) {
                overviewCharts.demografi.destroy();
            }

            overviewCharts.demografi = new Chart(canvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels,
                    datasets: [
                        {
                            label: 'Laki-laki',
                            data: dataL,
                            backgroundColor: '#0284c7',
                            borderRadius: 3
                        },
                        {
                            label: 'Perempuan',
                            data: dataP,
                            backgroundColor: '#10b981',
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 10,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                font: { size: 11, weight: '600' }
                            }
                        },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: ctx => `${ctx.dataset.label}: ${Number(ctx.parsed.y).toLocaleString('id-ID')} Jiwa`
                            }
                        }
                    },
                    scales: {
                        x: {
                            stacked: true,
                            grid: { display: false },
                            ticks: { font: { size: 10 }, color: '#475569', maxRotation: 40, minRotation: 0 }
                        },
                        y: {
                            stacked: true,
                            beginAtZero: true,
                            grid: { color: '#f1f5f9' },
                            ticks: {
                                font: { size: 10.5 },
                                color: '#64748b',
                                callback: v => Number(v).toLocaleString('id-ID')
                            }
                        }
                    }
                }
            });
        }

        function setOverviewSektorMode(mode) {
            overviewSektorMode = mode === 'infrastruktur' ? 'infrastruktur' : 'komoditas';
            ['komoditas', 'infrastruktur'].forEach(key => {
                const btn = document.getElementById('ovSektorMode-' + key);
                if (btn) {
                    btn.className = (key === overviewSektorMode) ? 'btn btn-view-tab active' : 'btn btn-view-tab';
                }
            });
            renderOverviewSektorChart();
        }

        function renderOverviewSektorChart() {
            const canvas = document.getElementById('chartOverviewSektor');
            if (!canvas || typeof Chart === 'undefined') return;

            const titleEl = document.getElementById('overviewSektorChartTitle');
            const subEl = document.getElementById('overviewSektorChartSubtitle');

            if (overviewCharts.sektor) {
                overviewCharts.sektor.destroy();
            }

            if (overviewSektorMode === 'infrastruktur') {
                if (titleEl) titleEl.textContent = 'Sebaran Infrastruktur Desa (Top 7 Kecamatan)';
                if (subEl) subEl.textContent = 'Perbandingan sarana Sekolah, Faskes & BUMDes dari data PODES 2025';

                const topKec = [...(KECAMATAN_DATA || [])]
                    .sort((a, b) => (Number(b.total_sekolah || 0) + Number(b.total_faskes || 0) + Number(b.bumdes || 0)) - (Number(a.total_sekolah || 0) + Number(a.total_faskes || 0) + Number(a.bumdes || 0)))
                    .slice(0, 7);

                overviewCharts.sektor = new Chart(canvas.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: topKec.map(k => k.nama || '-'),
                        datasets: [
                            {
                                label: 'Sekolah',
                                data: topKec.map(k => Number(k.total_sekolah || 0)),
                                backgroundColor: '#3b82f6',
                                borderRadius: 4
                            },
                            {
                                label: 'Faskes',
                                data: topKec.map(k => Number(k.total_faskes || 0)),
                                backgroundColor: '#10b981',
                                borderRadius: 4
                            },
                            {
                                label: 'BUMDes',
                                data: topKec.map(k => Number(k.bumdes || 0)),
                                backgroundColor: '#f59e0b',
                                borderRadius: 4
                            }
                        ]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { boxWidth: 10, usePointStyle: true, pointStyle: 'circle', font: { size: 11, weight: '600' } }
                            },
                            tooltip: { backgroundColor: '#0f172a', padding: 10, cornerRadius: 8 }
                        },
                        scales: {
                            x: {
                                stacked: true,
                                beginAtZero: true,
                                grid: { color: '#f1f5f9' },
                                ticks: { font: { size: 10.5 }, color: '#64748b' }
                            },
                            y: {
                                stacked: true,
                                grid: { display: false },
                                ticks: { font: { size: 11, weight: '600' }, color: '#334155' }
                            }
                        }
                    }
                });
                return;
            }

            if (titleEl) titleEl.textContent = 'Top Komoditas Unggulan Desa';
            if (subEl) subEl.textContent = `Sebaran sektor komoditas di ${(FLAT_DESA_DATA || []).length} Desa Kolaka Utara`;

            const buckets = {
                'Kakao': 0,
                'Cengkeh': 0,
                'Nilam': 0,
                'Padi & Beras': 0,
                'Perikanan & Bahari': 0,
                'Kopi': 0,
                'Kelapa & Kopra': 0,
                'Lada & Rempah': 0
            };

            (FLAT_DESA_DATA || []).forEach(d => {
                const raw = String(d.komoditas || '').toLowerCase();
                if (!raw) return;
                if (raw.includes('kakao') || raw.includes('cokelat')) buckets['Kakao']++;
                if (raw.includes('cengkeh')) buckets['Cengkeh']++;
                if (raw.includes('nilam')) buckets['Nilam']++;
                if (raw.includes('padi') || raw.includes('beras') || raw.includes('gabah')) buckets['Padi & Beras']++;
                if (raw.includes('ikan') || raw.includes('rumput laut') || raw.includes('bandeng') || raw.includes('udang')) buckets['Perikanan & Bahari']++;
                if (raw.includes('kopi')) buckets['Kopi']++;
                if (raw.includes('kelapa') || raw.includes('kopra')) buckets['Kelapa & Kopra']++;
                if (raw.includes('lada') || raw.includes('merica') || raw.includes('pala')) buckets['Lada & Rempah']++;
            });

            const sortedBuckets = Object.entries(buckets)
                .filter(([, count]) => count > 0)
                .sort((a, b) => b[1] - a[1])
                .slice(0, 7);

            overviewCharts.sektor = new Chart(canvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: sortedBuckets.map(([name]) => name),
                    datasets: [{
                        label: 'Jumlah Desa',
                        data: sortedBuckets.map(([, count]) => count),
                        backgroundColor: ['#059669', '#10b981', '#34d399', '#0284c7', '#f59e0b', '#8b5cf6', '#ec4899'],
                        borderRadius: 6,
                        maxBarThickness: 22
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: ctx => `${ctx.parsed.x} Desa menghasilkan komoditas ini`
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: { color: '#f1f5f9' },
                            ticks: { font: { size: 10.5 }, color: '#64748b' }
                        },
                        y: {
                            grid: { display: false },
                            ticks: { font: { size: 11, weight: '600' }, color: '#334155' }
                        }
                    }
                }
            });
        }

        function setOverviewPriorityMode(mode) {
            overviewPriorityMode = mode === 'top' ? 'top' : 'prioritas';
            ['prioritas', 'top'].forEach(key => {
                const btn = document.getElementById('ovPriorityTab-' + key);
                if (btn) {
                    btn.className = (key === overviewPriorityMode) ? 'btn btn-view-tab active' : 'btn btn-view-tab';
                }
            });
            renderOverviewPriorityList();
        }

        function renderOverviewPriorityList() {
            const tbody = document.getElementById('overviewPriorityTbody');
            if (!tbody) return;

            const subEl = document.getElementById('overviewPrioritySubtitle');
            const list = Array.isArray(FLAT_DESA_DATA) ? [...FLAT_DESA_DATA] : [];
            let rows = [];

            if (overviewPriorityMode === 'top') {
                if (subEl) subEl.textContent = '6 desa dengan skor Indeks Pembangunan Desa (IPD) tertinggi';
                rows = list.sort((a, b) => Number(b.ipd || 0) - Number(a.ipd || 0)).slice(0, 6);
            } else {
                const nonMandiri = list.filter(d => String(d.status || '').toLowerCase() !== 'mandiri')
                    .sort((a, b) => Number(a.ipd || 0) - Number(b.ipd || 0));
                if (subEl) subEl.textContent = `${nonMandiri.length} desa sasaran akselerasi menuju status Mandiri (IPD < 70)`;
                rows = nonMandiri.slice(0, 6);
            }

            if (!rows.length) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Seluruh desa sudah berstatus Mandiri.</td></tr>';
                return;
            }

            tbody.innerHTML = rows.map(d => {
                const st = d.status || 'Maju';
                const badgeCls = st === 'Mandiri'
                    ? 'bg-success-subtle text-success border-success-subtle'
                    : (st === 'Maju' ? 'bg-warning-subtle text-warning border-warning-subtle' : 'bg-info-subtle text-info border-info-subtle');

                const safeNama = String(d.nama_desa || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
                const safeKec = String(d.nama_kec || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
                const safeKom = String(d.komoditas || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
                const safeFaskes = String(d.faskes || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");

                const canEdit = !IS_OPERATOR_DESA || String(d.nama_desa || '').toUpperCase() === OPERATOR_DESA_NAME;
                const actionBtn = canEdit
                    ? `<button type="button" onclick="editDesaData('${safeNama}', '${safeKec}', '${d.ipd}', '${st}', '${safeKom}', '${safeFaskes}', '${d.lat}', '${d.lng}')" class="btn btn-sm btn-outline-success rounded-pill px-2.5 py-0.5 fw-semibold" style="font-size: 11px;">Edit</button>`
                    : '<span class="text-muted font-mono-num" style="font-size: 11px;">-</span>';

                return `
                    <tr>
                        <td class="px-3">
                            <div class="fw-bold text-dark">${escapeAdminHtml(d.nama_desa)}</div>
                            <div class="text-muted" style="font-size: 11px;">Kec. ${escapeAdminHtml(d.nama_kec)}</div>
                        </td>
                        <td><span class="badge ${badgeCls} border rounded-pill px-2 py-0.5 fw-semibold">${escapeAdminHtml(st)}</span></td>
                        <td class="text-end fw-bold font-mono-num text-success">${Number(d.ipd || 0).toFixed(1)}</td>
                        <td class="text-muted text-truncate" style="max-width: 170px;">${escapeAdminHtml(d.komoditas || '-')}</td>
                        <td class="text-center px-3">${actionBtn}</td>
                    </tr>
                `;
            }).join('');
        }

        // =====================================================================
        // RINGKASAN AGREGAT PORTAL (/portal/agregat & /portal) EDITOR
        // =====================================================================
        function setPortalAggregateFormValues(vals) {
            if (!vals) return;
            const setVal = (id, v) => {
                const el = document.getElementById(id);
                if (el && v !== undefined && v !== null) el.value = v;
            };
            setVal('aggInputJudul', vals.judul_ringkasan ?? 'Ringkasan Agregat Kabupaten Kolaka Utara');
            setVal('aggInputSumber', vals.label_sumber ?? 'BPS PODES 2025');
            setVal('aggInputPendudukL', Number(vals.total_penduduk_l ?? 0));
            setVal('aggInputPendudukP', Number(vals.total_penduduk_p ?? 0));
            setVal('aggInputPendudukTotal', Number(vals.total_penduduk ?? 0));
            setVal('aggInputKepadatan', Number(vals.kepadatan_rata ?? 0).toFixed(1));
            setVal('aggInputTotalKecamatan', Number(vals.total_kecamatan ?? 15));
            setVal('aggInputTotalDesa', Number(vals.total_desa ?? 133));
            setVal('aggInputSexRatio', Number(vals.rasio_jenis_kelamin ?? 100).toFixed(1));
            setVal('aggInputImk', Number(vals.total_imk ?? 0));
            setVal('aggInputRasioListrik', Number(vals.rasio_listrik ?? 91.5).toFixed(2));
            setVal('aggInputPlnKk', Number(vals.total_pln_kk ?? 0));
            updatePortalAggregatePreview();
        }

        function onAggregateLPInput() {
            const pL = parseInt(document.getElementById('aggInputPendudukL')?.value || '0', 10) || 0;
            const pP = parseInt(document.getElementById('aggInputPendudukP')?.value || '0', 10) || 0;
            const totEl = document.getElementById('aggInputPendudukTotal');
            if (totEl) totEl.value = pL + pP;
            const sexEl = document.getElementById('aggInputSexRatio');
            if (sexEl && pP > 0) {
                sexEl.value = ((pL / pP) * 100).toFixed(1);
            }
            updatePortalAggregatePreview();
        }

        function calcAggregateTotalPenduduk() {
            const pL = parseInt(document.getElementById('aggInputPendudukL')?.value || '0', 10) || 0;
            const pP = parseInt(document.getElementById('aggInputPendudukP')?.value || '0', 10) || 0;
            const totEl = document.getElementById('aggInputPendudukTotal');
            if (totEl) totEl.value = pL + pP;
            updatePortalAggregatePreview();
        }

        function calcAggregateSexRatio() {
            const pL = parseInt(document.getElementById('aggInputPendudukL')?.value || '0', 10) || 0;
            const pP = parseInt(document.getElementById('aggInputPendudukP')?.value || '0', 10) || 0;
            const sexEl = document.getElementById('aggInputSexRatio');
            if (sexEl) {
                sexEl.value = pP > 0 ? ((pL / pP) * 100).toFixed(1) : '100.0';
            }
            updatePortalAggregatePreview();
        }

        function updatePortalAggregatePreview() {
            const pL = parseInt(document.getElementById('aggInputPendudukL')?.value || '0', 10) || 0;
            const pP = parseInt(document.getElementById('aggInputPendudukP')?.value || '0', 10) || 0;
            const pTot = parseInt(document.getElementById('aggInputPendudukTotal')?.value || '0', 10) || 0;
            const kep = parseFloat(document.getElementById('aggInputKepadatan')?.value || '0') || 0;
            const nKec = parseInt(document.getElementById('aggInputTotalKecamatan')?.value || '0', 10) || 0;
            const nDesa = parseInt(document.getElementById('aggInputTotalDesa')?.value || '0', 10) || 0;
            const sex = parseFloat(document.getElementById('aggInputSexRatio')?.value || '0') || 0;
            const imk = parseInt(document.getElementById('aggInputImk')?.value || '0', 10) || 0;
            const plnPct = parseFloat(document.getElementById('aggInputRasioListrik')?.value || '0') || 0;
            const judul = (document.getElementById('aggInputJudul')?.value || '').trim() || 'Ringkasan Agregat Kabupaten Kolaka Utara';
            const sumber = (document.getElementById('aggInputSumber')?.value || '').trim() || 'BPS PODES 2025';

            const setText = (id, text) => {
                const el = document.getElementById(id);
                if (el) el.textContent = text;
            };
            setText('aggPreviewJudul', judul);
            setText('aggPreviewSumber', sumber);
            setText('aggPreviewTotalPenduduk', pTot.toLocaleString('id-ID'));
            setText('aggPreviewLP', `L: ${pL.toLocaleString('id-ID')} \u2022 P: ${pP.toLocaleString('id-ID')}`);
            setText('aggPreviewKepadatan', kep.toFixed(1));
            setText('aggPreviewCakupan', `Cakupan ${nKec} Kecamatan / ${nDesa} Desa`);
            setText('aggPreviewSexRatio', sex.toFixed(1));
            setText('aggPreviewImk', imk.toLocaleString('id-ID'));
            setText('aggPreviewPln', `Listrik PLN: ${plnPct.toFixed(2)}%`);
        }

        function computeLiveKecamatanAggregateDefaults() {
            const base = (PORTAL_AGGREGATE_STATE && PORTAL_AGGREGATE_STATE.defaults)
                ? { ...PORTAL_AGGREGATE_STATE.defaults }
                : {};
            if (Array.isArray(KECAMATAN_DATA) && KECAMATAN_DATA.length > 0) {
                let l = 0, p = 0, tot = 0, imk = 0, pln = 0, desaCount = 0;
                KECAMATAN_DATA.forEach(k => {
                    const kL = Number(k.penduduk_l || 0);
                    const kP = Number(k.penduduk_p || 0);
                    l += kL;
                    p += kP;
                    tot += Number(k.penduduk_total || (kL + kP));
                    imk += Number(k.imk || 0);
                    pln += Number(k.pln_kk || 0);
                    desaCount += Number(k.desa_count || (Array.isArray(k.desaList) ? k.desaList.length : 0));
                });
                base.total_kecamatan = KECAMATAN_DATA.length;
                base.total_desa = desaCount || base.total_desa || 133;
                base.total_penduduk_l = l;
                base.total_penduduk_p = p;
                base.total_penduduk = tot || (l + p);
                base.rasio_jenis_kelamin = p > 0 ? Number(((l / p) * 100).toFixed(1)) : 100.0;
                base.total_imk = imk;
                base.total_pln_kk = pln;
            }
            return base;
        }

        function onAggregatePlnKkInput() {
            const plnKk = parseInt(document.getElementById('aggInputPlnKk')?.value || '0', 10) || 0;
            const meta = (PORTAL_AGGREGATE_STATE && PORTAL_AGGREGATE_STATE.meta) ? PORTAL_AGGREGATE_STATE.meta : null;
            const pctEl = document.getElementById('aggInputRasioListrik');
            if (pctEl && meta) {
                const nonPln = Number(meta.total_non_pln_kk || 0);
                const tanpa = Number(meta.total_tanpa_listrik_kk || 0);
                const denom = plnKk + nonPln + tanpa;
                if (denom > 0) {
                    pctEl.value = ((plnKk / denom) * 100).toFixed(2);
                }
            }
            updatePortalAggregatePreview();
        }

        async function refreshPortalAggregateFromPodes(forceFillDefaults = false) {
            try {
                const res = await fetch('/admin/portal-agregat/summary', {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (res.ok && data.success && data.aggregate) {
                    PORTAL_AGGREGATE_STATE = data.aggregate;
                    if (forceFillDefaults) {
                        setPortalAggregateFormValues(PORTAL_AGGREGATE_STATE.defaults || PORTAL_AGGREGATE_STATE.active);
                        showToast('✅ Nilai form diisi otomatis dari akumulasi data PODES terbaru!');
                    } else if (!PORTAL_AGGREGATE_STATE.is_custom && PORTAL_AGGREGATE_STATE.active) {
                        setPortalAggregateFormValues(PORTAL_AGGREGATE_STATE.active);
                    }
                    return true;
                }
            } catch (err) {
                console.error(err);
            }
            return false;
        }

        async function fillAggregateFromDefaults() {
            const ok = await refreshPortalAggregateFromPodes(true);
            if (!ok) {
                const defs = computeLiveKecamatanAggregateDefaults();
                setPortalAggregateFormValues(defs);
                showToast('Nilai form diisi ulang dari hitungan otomatis Master Kecamatan. Klik Simpan untuk mempublikasikan.');
            }
        }

        async function savePortalAggregateData(e, action = 'save') {
            if (e) e.preventDefault();

            if (action === 'reset') {
                const ok = await showAdminConfirm('Kembalikan seluruh angka Ringkasan Agregat Kabupaten agar dihitung otomatis dari Master Kecamatan?', {
                    title: 'Reset Ringkasan Agregat?',
                    confirmText: 'Ya, Reset Otomatis',
                    variant: 'warning',
                    icon: 'bi-arrow-counterclockwise'
                });
                if (!ok) return;
            }

            const btn = document.getElementById(action === 'reset' ? 'btnResetPortalAggregate' : 'btnSavePortalAggregate');
            const originalHtml = btn ? btn.innerHTML : '';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Memproses...';
            }

            try {
                const payload = {
                    action,
                    judul_ringkasan: document.getElementById('aggInputJudul')?.value || '',
                    label_sumber: document.getElementById('aggInputSumber')?.value || '',
                    total_penduduk_l: parseInt(document.getElementById('aggInputPendudukL')?.value || '0', 10) || 0,
                    total_penduduk_p: parseInt(document.getElementById('aggInputPendudukP')?.value || '0', 10) || 0,
                    total_penduduk: parseInt(document.getElementById('aggInputPendudukTotal')?.value || '0', 10) || 0,
                    kepadatan_rata: parseFloat(document.getElementById('aggInputKepadatan')?.value || '0') || 0,
                    total_kecamatan: parseInt(document.getElementById('aggInputTotalKecamatan')?.value || '0', 10) || 0,
                    total_desa: parseInt(document.getElementById('aggInputTotalDesa')?.value || '0', 10) || 0,
                    rasio_jenis_kelamin: parseFloat(document.getElementById('aggInputSexRatio')?.value || '0') || 0,
                    total_imk: parseInt(document.getElementById('aggInputImk')?.value || '0', 10) || 0,
                    rasio_listrik: parseFloat(document.getElementById('aggInputRasioListrik')?.value || '0') || 0,
                    total_pln_kk: parseInt(document.getElementById('aggInputPlnKk')?.value || '0', 10) || 0
                };

                const res = await fetch('/admin/portal-agregat/save', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();

                if (res.ok && data.success) {
                    PORTAL_AGGREGATE_STATE = data.aggregate || PORTAL_AGGREGATE_STATE;
                    if (PORTAL_AGGREGATE_STATE && PORTAL_AGGREGATE_STATE.active) {
                        setPortalAggregateFormValues(PORTAL_AGGREGATE_STATE.active);
                    }
                    const badgeEl = document.getElementById('aggModeStatusBadge');
                    if (badgeEl) {
                        const isCustom = Boolean(PORTAL_AGGREGATE_STATE?.is_custom);
                        badgeEl.className = isCustom
                            ? 'badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2.5 py-1 fw-bold'
                            : 'badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-bold';
                        badgeEl.textContent = isCustom ? 'Mode Edit Manual Aktif' : 'Mode Hitung Otomatis';
                    }
                    const infoEl = document.getElementById('aggLastUpdatedInfo');
                    if (infoEl) {
                        if (PORTAL_AGGREGATE_STATE?.is_custom && PORTAL_AGGREGATE_STATE.updated_at) {
                            infoEl.innerHTML = `Diubah manual pada <strong>${escapeAdminHtml(PORTAL_AGGREGATE_STATE.updated_at)}</strong> oleh ${escapeAdminHtml(PORTAL_AGGREGATE_STATE.updated_by || 'Administrator')}`;
                        } else {
                            infoEl.textContent = 'Nilai saat ini dihitung otomatis dari akumulasi Master Kecamatan & data PODES 2025.';
                        }
                    }
                    showToast(data.message || 'Ringkasan Agregat Portal berhasil diperbarui!');
                } else {
                    alert(data.message || 'Gagal menyimpan Ringkasan Agregat Portal.');
                }
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan jaringan saat menyimpan Ringkasan Agregat Portal.');
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                }
            }
        }

        // =========================================================================
        // VIDEO MICROLEARNING CONTROLLER
        // =========================================================================
        const adminMicroVideosList = [
            {
                id: "RXV4X0cOIA0",
                title: "1. Profil & Pengenalan Desa Cantik",
                displayTitle: "Profil & Pengenalan Desa Cantik",
                subtitle: "Materi Seri 1 • Video Edukasi Desa Cantik BPS Kolaka Utara",
                duration: "4 Menit",
                points: [
                    { title: "Prinsip Satu Data Indonesia (SDI)", desc: "Memahami standar data, metadata baku, serta kode referensi statistik desa yang interoperabel." },
                    { title: "Peran Agen Statistik Desa", desc: "Aparatur desa bertindak sebagai garda terdepan pengumpul, verifikator, dan pembina basis data monografi." },
                    { title: "Validasi & Konsistensi PODES", desc: "Menjaga ketelitian pendataan lapangan guna menghindari anomali data fasilitas desa dan kependudukan." },
                    { title: "Pemanfaatan Data Sektoral", desc: "Transformasi data statistik menjadi infografis potensi desa dan acuan penentuan kebijakan APBDes." }
                ]
            },
            {
                id: "RXV4X0cOIA0",
                title: "2. Konsep Dasar Statistik Sektoral",
                displayTitle: "Konsep Dasar Statistik Sektoral",
                subtitle: "Materi Seri 2 • Variabel Makro & Tata Kelola Statistik",
                duration: "6 Menit",
                points: [
                    { title: "Klasifikasi Data Sektoral", desc: "Membedakan kebutuhan data statistik dasar nasional dengan data sektoral tingkat desa." },
                    { title: "44 Variabel Makro Desa", desc: "Penguasaan 44 indikator kunci mencakup kependudukan, kesehatan, perumahan, dan ketenagakerjaan." },
                    { title: "Instrumen Kuesioner Baku", desc: "Teknik wawancara terstandarisasi untuk mendapatkan respon akurat dari kepala keluarga (KK)." },
                    { title: "Integrasi Portal SDI", desc: "Penyelarasan kode wilayah desa dengan sistem Satu Data Indonesia BPS RI." }
                ]
            },
            {
                id: "RXV4X0cOIA0",
                title: "3. Tata Cara Pengisian Data PODES",
                displayTitle: "Tata Cara Pengisian Data PODES",
                subtitle: "Materi Seri 3 • Verifikasi Potensi & Sarana Prasarana Desa",
                duration: "8 Menit",
                points: [
                    { title: "Katalog Fasilitas Publik", desc: "Pendataan sarana pendidikan, fasilitas kesehatan, dan sentra ekonomi perdagangan desa." },
                    { title: "Deteksi Kerawanan Bencana", desc: "Pencatatan mitigasi resiko bencana alam dan kesiapsiagaan aparatur di lingkungan desa." },
                    { title: "Verifikasi Keberadaan Komoditas", desc: "Inventarisasi potensi unggulan pertanian, perkebunan kakao, cengkeh, dan hasil laut." },
                    { title: "Cek Silang Rekonsiliasi", desc: "Menghindari duplikasi pelaporan data antar dusun dan register kependudukan." }
                ]
            },
            {
                id: "RXV4X0cOIA0",
                title: "4. Praktik Pengolahan Data Excel",
                displayTitle: "Praktik Pengolahan Data Excel",
                subtitle: "Materi Seri 4 • Standardisasi Format Tabel & Visualisasi",
                duration: "7 Menit",
                points: [
                    { title: "Struktur Tabel Standar SDI", desc: "Format kolom, tipe data numeric/text, dan aturan penulisan kode baris di Microsoft Excel." },
                    { title: "Rumus Kunci Statistik", desc: "Penerapan formula SUM, AVERAGE, COUNTIF, dan VLOOKUP untuk komputasi cepat monografi." },
                    { title: "Pembersihan Data (Cleansing)", desc: "Menemukan nilai kosong (missing value), format tanggal yang keliru, dan anomali angka." },
                    { title: "Grafik & Infografis Otomatis", desc: "Membuat piramida penduduk dan grafik donat distribusi fasilitas siap publikasi." }
                ]
            }
        ];

        let adminActiveVideoIndex = 0;
        const adminVideoCompletedFlags = [true, false, false, false];
        let isAdminVideoMuted = false;

        function renderAdminPlaylistUI() {
            const listEl = document.getElementById('adminVideoPlaylistList');
            if (!listEl) return;

            let html = '';
            adminMicroVideosList.forEach((vid, idx) => {
                const isActive = idx === adminActiveVideoIndex;
                const isDone = adminVideoCompletedFlags[idx];

                if (isActive) {
                    html += `
                        <div onclick="selectAdminMicroVideo(${idx})" id="admin-playlist-item-${idx}" class="p-3 rounded-3 d-flex align-items-center justify-content-between gap-3 shadow-xs" style="background: #ecfdf5; border: 1.5px solid #10b981; cursor: pointer;">
                            <div class="d-flex align-items-center gap-2.5 overflow-hidden">
                                <div class="rounded-2 d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0" style="width: 32px; height: 32px; background: #059669; font-size: 11px;">
                                    ▶
                                </div>
                                <div class="overflow-hidden">
                                    <div class="fw-bold text-truncate" style="font-size: 12px; color: #064e3b;">${vid.title}</div>
                                    <div class="d-flex align-items-center gap-1.5 text-muted" style="font-size: 10.5px;">
                                        <span class="text-success fw-semibold">Durasi: ${vid.duration}</span>
                                        <span>•</span>
                                        <span class="fw-bold text-success">Sedang Diputar</span>
                                    </div>
                                </div>
                            </div>
                            <span class="text-success fs-5 flex-shrink-0">
                                <i class="bi bi-check-circle-fill"></i>
                            </span>
                        </div>
                    `;
                } else {
                    html += `
                        <div onclick="selectAdminMicroVideo(${idx})" id="admin-playlist-item-${idx}" class="p-3 rounded-3 d-flex align-items-center justify-content-between gap-3 bg-white border" style="cursor: pointer; transition: all 0.15s ease-in-out;">
                            <div class="d-flex align-items-center gap-2.5 overflow-hidden">
                                <div class="rounded-2 d-flex align-items-center justify-content-center fw-bold flex-shrink-0 ${isDone ? 'text-success' : 'text-secondary'}" style="width: 32px; height: 32px; background: ${isDone ? '#dcfce7' : '#f1f5f9'}; font-size: 11px;">
                                    ${idx + 1}
                                </div>
                                <div class="overflow-hidden">
                                    <div class="fw-semibold text-dark text-truncate" style="font-size: 12px;">${vid.title}</div>
                                    <div class="d-flex align-items-center gap-1.5 text-muted" style="font-size: 10.5px;">
                                        <span>Durasi: ${vid.duration}</span>
                                        <span>•</span>
                                        <span class="${isDone ? 'text-success fw-semibold' : ''}">${isDone ? 'Selesai Ditonton' : 'Seri Modul'}</span>
                                    </div>
                                </div>
                            </div>
                            <span class="${isDone ? 'text-success' : 'text-muted'} fs-5 flex-shrink-0">
                                <i class="bi ${isDone ? 'bi-check-circle-fill' : 'bi-play-circle'}"></i>
                            </span>
                        </div>
                    `;
                }
            });

            listEl.innerHTML = html;

            const completedCount = adminVideoCompletedFlags.filter(Boolean).length;
            const pct = Math.round((completedCount / adminMicroVideosList.length) * 100);
            const pBar = document.getElementById('adminPlaylistProgressBar');
            const pText = document.getElementById('adminPlaylistProgressLabel');
            if (pBar) {
                pBar.style.width = pct + '%';
                pBar.setAttribute('aria-valuenow', pct);
            }
            if (pText) {
                pText.textContent = `${completedCount} dari 4 Selesai (${pct}%)`;
            }
        }

        function selectAdminMicroVideo(index) {
            if (index < 0 || index >= adminMicroVideosList.length) return;
            adminActiveVideoIndex = index;
            adminVideoCompletedFlags[index] = true;
            const vid = adminMicroVideosList[index];

            const titleEl = document.getElementById('adminVideoTitle');
            const subEl = document.getElementById('adminVideoSubtitle');
            const durEl = document.getElementById('adminVideoDurationBadge');
            if (titleEl) titleEl.textContent = vid.displayTitle;
            if (subEl) subEl.textContent = vid.subtitle;
            if (durEl) durEl.textContent = 'Durasi: ' + vid.duration;

            const iframe = document.getElementById('adminMainVideoIframe');
            if (iframe) {
                iframe.setAttribute('src', `https://www.youtube.com/embed/${vid.id}?autoplay=1&enablejsapi=1&rel=0`);
            }
            const overlay = document.getElementById('adminVideoPlayOverlay');
            if (overlay) overlay.style.display = 'none';

            const ptsContainer = document.getElementById('adminVideoLearningPointsContainer');
            if (ptsContainer && vid.points) {
                ptsContainer.innerHTML = vid.points.map((pt, i) => `
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-light border h-100 d-flex align-items-start gap-2.5">
                            <span class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-success flex-shrink-0" style="width: 22px; height: 22px; background: #dcfce7; font-size: 11px;">${i + 1}</span>
                            <div class="small leading-snug">
                                <strong class="text-dark d-block mb-1">${pt.title}</strong>
                                <span class="text-muted">${pt.desc}</span>
                            </div>
                        </div>
                    </div>
                `).join('');
            }

            renderAdminPlaylistUI();
            if (typeof showToast === 'function') {
                showToast(`🎬 Memutar materi: ${vid.displayTitle}`);
            }
        }

        function playAdminMicrolearningVideo(unmute = true) {
            const overlay = document.getElementById('adminVideoPlayOverlay');
            if (overlay) overlay.style.display = 'none';
            const iframe = document.getElementById('adminMainVideoIframe');
            if (!iframe) return;

            const currentSrc = iframe.getAttribute('src') || '';
            if (!currentSrc.includes('autoplay=1')) {
                iframe.setAttribute('src', 'https://www.youtube.com/embed/RXV4X0cOIA0?autoplay=1&enablejsapi=1&rel=0');
            }

            try {
                iframe.contentWindow.postMessage('{"event":"command","func":"playVideo","args":""}', '*');
                if (unmute) {
                    iframe.contentWindow.postMessage('{"event":"command","func":"unMute","args":""}', '*');
                    iframe.contentWindow.postMessage('{"event":"command","func":"setVolume","args":[100]}', '*');
                    isAdminVideoMuted = false;
                    const textEl = document.getElementById('adminTextVideoSound');
                    const iconEl = document.getElementById('adminIconVideoSound');
                    if (textEl) textEl.textContent = 'Suara Aktif';
                    if (iconEl) iconEl.textContent = '🔊';
                }
            } catch(e) {}
            if (typeof showToast === 'function') {
                showToast('▶ Memutar Video Edukasi Microlearning BPS...');
            }
        }

        function toggleAdminVideoSound() {
            const iframe = document.getElementById('adminMainVideoIframe');
            if (!iframe) return;
            isAdminVideoMuted = !isAdminVideoMuted;
            try {
                if (isAdminVideoMuted) {
                    iframe.contentWindow.postMessage('{"event":"command","func":"mute","args":""}', '*');
                    const textEl = document.getElementById('adminTextVideoSound');
                    const iconEl = document.getElementById('adminIconVideoSound');
                    if (textEl) textEl.textContent = 'Mute';
                    if (iconEl) iconEl.textContent = '🔇';
                } else {
                    iframe.contentWindow.postMessage('{"event":"command","func":"unMute","args":""}', '*');
                    iframe.contentWindow.postMessage('{"event":"command","func":"setVolume","args":[100]}', '*');
                    const textEl = document.getElementById('adminTextVideoSound');
                    const iconEl = document.getElementById('adminIconVideoSound');
                    if (textEl) textEl.textContent = 'Suara Aktif';
                    if (iconEl) iconEl.textContent = '🔊';
                }
            } catch(e) {}
        }

        function toggleAdminVideoFullscreen() {
            const iframe = document.getElementById('adminMainVideoIframe');
            if (!iframe) return;
            if (iframe.requestFullscreen) {
                iframe.requestFullscreen();
            } else if (iframe.webkitRequestFullscreen) {
                iframe.webkitRequestFullscreen();
            } else if (iframe.msRequestFullscreen) {
                iframe.msRequestFullscreen();
            }
        }

        function completeAdminVideoAndNext() {
            adminVideoCompletedFlags[adminActiveVideoIndex] = true;
            if (adminActiveVideoIndex < adminMicroVideosList.length - 1) {
                const nextIdx = adminActiveVideoIndex + 1;
                if (typeof showToast === 'function') {
                    showToast('✅ Seri selesai! Melanjutkan ke materi berikutnya...');
                }
                setTimeout(() => {
                    selectAdminMicroVideo(nextIdx);
                }, 300);
            } else {
                renderAdminPlaylistUI();
                if (typeof showToast === 'function') {
                    showToast('🎉 Selamat! Anda telah menyelesaikan seluruh 4 seri Video Microlearning!');
                }
            }
        }

        // =========================================================================
        // MANAJEMEN GALERI FOTO DESA CANTIK (/descan)
        // =========================================================================
        function updateGaleriCountsUi() {
            const total = Array.isArray(DESCAN_GALERI_ITEMS) ? DESCAN_GALERI_ITEMS.length : 0;
            const headerCount = document.getElementById('galeriHeaderCount');
            const overviewCount = document.getElementById('overviewGaleriCount');
            if (headerCount) headerCount.textContent = total;
            if (overviewCount) overviewCount.textContent = total;
        }

        function renderAdminGaleriGrid() {
            const grid = document.getElementById('galeriGridContainer');
            const emptyEl = document.getElementById('galeriEmptyState');
            if (!grid) return;

            const q = (document.getElementById('inputSearchGaleri')?.value || '').trim().toLowerCase();
            const catFilter = document.getElementById('filterGaleriCategory')?.value || 'all';

            const filtered = (DESCAN_GALERI_ITEMS || []).filter(item => {
                const matchCat = catFilter === 'all' || item.cat === catFilter;
                const haystack = [item.title, item.desc, item.desa, item.badge].join(' ').toLowerCase();
                const matchQuery = !q || haystack.includes(q);
                return matchCat && matchQuery;
            });

            updateGaleriCountsUi();

            if (filtered.length === 0) {
                grid.innerHTML = '';
                if (emptyEl) emptyEl.style.display = 'block';
                return;
            }
            if (emptyEl) emptyEl.style.display = 'none';

            grid.innerHTML = filtered.map(g => {
                const catLabel = DESCAN_GALERI_CATEGORY_LABELS[g.cat] || 'Pembinaan BPS';
                const safeId = escapeAdminHtml(g.id || '');
                const safeImg = escapeAdminHtml(g.img || '/images/desa-cantik-hero.jpg');
                const safeDesa = escapeAdminHtml(g.desa || '-');
                const safeBadge = escapeAdminHtml(g.badge || catLabel);
                const safeTitle = escapeAdminHtml(g.title || '-');
                const safeDesc = escapeAdminHtml(g.desc || '');

                return `
                    <div class="col-12 col-sm-6 col-xl-4 col-xxl-3 galeri-card-col" data-id="${safeId}" data-cat="${escapeAdminHtml(g.cat || 'pembinaan')}">
                        <div class="bento-card overflow-hidden h-100 d-flex flex-column">
                            <div class="position-relative" style="aspect-ratio: 16/9; background: #0f172a;">
                                <img src="${safeImg}" alt="${safeTitle}" class="w-100 h-100 object-fit-cover" onerror="this.src='/images/desa-cantik-hero.jpg'">
                                <div class="position-absolute top-0 start-0 end-0 p-2.5 d-flex align-items-center justify-content-between gap-2">
                                    <span class="badge bg-dark bg-opacity-75 text-white border border-white border-opacity-25 rounded-pill text-truncate" style="font-size: 10px; max-width: 55%;">
                                        <i class="bi bi-geo-alt-fill text-emerald-300 me-1"></i>${safeDesa}
                                    </span>
                                    <span class="badge bg-success text-white rounded-pill fw-bold text-truncate" style="font-size: 9.5px; max-width: 42%;">
                                        ${safeBadge}
                                    </span>
                                </div>
                            </div>
                            <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between gap-2.5 bg-white">
                                <div>
                                    <div class="text-uppercase fw-bold text-success mb-1" style="font-size: 10px; letter-spacing: 0.5px;">${escapeAdminHtml(catLabel)}</div>
                                    <h6 class="fw-bold text-dark mb-1 text-truncate" title="${safeTitle}">${safeTitle}</h6>
                                    <p class="text-muted mb-0" style="font-size: 11.5px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">${safeDesc}</p>
                                </div>
                                <div class="pt-2 border-top d-flex align-items-center gap-2">
                                    <button type="button" onclick="editGaleriById('${safeId}')" class="btn btn-sm btn-outline-success flex-grow-1 rounded-pill fw-bold py-1 d-flex align-items-center justify-content-center gap-1" style="font-size: 11.5px;">
                                        <i class="bi bi-pencil-square"></i>
                                        <span>Edit</span>
                                    </button>
                                    <button type="button" onclick="deleteGaleriById('${safeId}')" class="btn btn-sm btn-outline-danger rounded-pill fw-bold px-2.5 py-1 d-flex align-items-center justify-content-center" style="font-size: 11.5px;" title="Hapus Foto">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function filterGaleriCards() {
            renderAdminGaleriGrid();
        }

        function openGaleriEditorView() {
            const dirView = document.getElementById('galeriDirectoryView');
            const edView = document.getElementById('galeriEditorView');
            if (dirView) dirView.style.display = 'none';
            if (edView) edView.style.display = 'block';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function closeGaleriEditor() {
            const dirView = document.getElementById('galeriDirectoryView');
            const edView = document.getElementById('galeriEditorView');
            if (edView) edView.style.display = 'none';
            if (dirView) dirView.style.display = 'block';
        }

        function updateGaleriLivePreview() {
            const titleVal = document.getElementById('editGaleriTitle')?.value.trim() || 'Judul Foto Dokumentasi';
            const descVal = document.getElementById('editGaleriDesc')?.value.trim() || 'Deskripsi singkat kegiatan atau potensi desa...';
            const desaVal = document.getElementById('editGaleriDesa')?.value.trim() || 'Kolaka Utara';
            const catVal = document.getElementById('editGaleriCat')?.value || 'pembinaan';
            const catLabel = DESCAN_GALERI_CATEGORY_LABELS[catVal] || 'Pembinaan BPS';
            const badgeVal = document.getElementById('editGaleriBadge')?.value.trim() || catLabel;
            const imgUrl = document.getElementById('editGaleriImgUrl')?.value.trim() || '/images/desa-cantik-hero.jpg';

            const fileInput = document.getElementById('editGaleriImgFile');
            const previewImg = document.getElementById('galeriPreviewImg');
            if (previewImg && (!fileInput || !fileInput.files || !fileInput.files[0])) {
                previewImg.src = imgUrl;
            }
            const tEl = document.getElementById('galeriPreviewTitle');
            const dEl = document.getElementById('galeriPreviewDesc');
            const desaEl = document.getElementById('galeriPreviewDesa');
            const catEl = document.getElementById('galeriPreviewCat');
            const badgeEl = document.getElementById('galeriPreviewBadge');

            if (tEl) tEl.textContent = titleVal;
            if (dEl) dEl.textContent = descVal;
            if (desaEl) desaEl.textContent = desaVal;
            if (catEl) catEl.textContent = catLabel;
            if (badgeEl) badgeEl.textContent = badgeVal;
        }

        function previewGaleriPhotoFile(input) {
            if (!input || !input.files || !input.files[0]) return;
            const file = input.files[0];
            const labelEl = document.getElementById('editGaleriFileLabel');
            if (labelEl) labelEl.textContent = file.name;
            const pickerEl = document.getElementById('editGaleriImgPicker');
            if (pickerEl) pickerEl.value = '';

            const reader = new FileReader();
            reader.onload = function(evt) {
                const previewImg = document.getElementById('galeriPreviewImg');
                if (previewImg && evt.target?.result) {
                    previewImg.src = evt.target.result;
                }
            };
            reader.readAsDataURL(file);
        }

        function selectGaleriPickerPhoto(val) {
            if (!val) return;
            const urlInput = document.getElementById('editGaleriImgUrl');
            const fileInput = document.getElementById('editGaleriImgFile');
            const labelEl = document.getElementById('editGaleriFileLabel');
            if (fileInput) fileInput.value = '';
            if (urlInput) urlInput.value = val;
            if (labelEl) labelEl.textContent = val.split('/').pop() || val;
            updateGaleriLivePreview();
        }

        function onGaleriCategoryChange() {
            const catVal = document.getElementById('editGaleriCat')?.value || 'pembinaan';
            const badgeInput = document.getElementById('editGaleriBadge');
            const defaults = Object.values(DESCAN_GALERI_CATEGORY_LABELS);
            if (badgeInput && (!badgeInput.value.trim() || defaults.includes(badgeInput.value.trim()))) {
                badgeInput.value = DESCAN_GALERI_CATEGORY_LABELS[catVal] || 'Pembinaan BPS';
            }
            updateGaleriLivePreview();
        }

        function openNewGaleriEditor() {
            switchAdminTab('galeri', true);
            document.getElementById('galeriEditorTitle').textContent = 'Tambah Foto Galeri Baru';
            document.getElementById('editGaleriId').value = '';
            document.getElementById('editGaleriTitle').value = '';
            document.getElementById('editGaleriCat').value = 'pembinaan';
            document.getElementById('editGaleriBadge').value = 'Pembinaan BPS';
            document.getElementById('editGaleriDesa').value = '';
            document.getElementById('editGaleriDesc').value = '';
            document.getElementById('editGaleriImgUrl').value = '/images/descan/galeri/foto_pencanangan.png';

            const fileInput = document.getElementById('editGaleriImgFile');
            if (fileInput) fileInput.value = '';
            const pickerEl = document.getElementById('editGaleriImgPicker');
            if (pickerEl) pickerEl.value = '';
            const labelEl = document.getElementById('editGaleriFileLabel');
            if (labelEl) labelEl.textContent = 'Belum ada berkas foto dipilih';

            updateGaleriLivePreview();
            openGaleriEditorView();
            setTimeout(() => document.getElementById('editGaleriTitle')?.focus(), 100);
        }

        function editGaleriById(id) {
            const item = (DESCAN_GALERI_ITEMS || []).find(entry => String(entry.id) === String(id));
            if (!item) return;

            switchAdminTab('galeri', true);
            document.getElementById('galeriEditorTitle').textContent = 'Edit Foto: ' + (item.title || '');
            document.getElementById('editGaleriId').value = item.id || '';
            document.getElementById('editGaleriTitle').value = item.title || '';
            document.getElementById('editGaleriCat').value = item.cat || 'pembinaan';
            document.getElementById('editGaleriBadge').value = item.badge || '';
            document.getElementById('editGaleriDesa').value = item.desa || '';
            document.getElementById('editGaleriDesc').value = item.desc || '';
            document.getElementById('editGaleriImgUrl').value = item.img || '';

            const fileInput = document.getElementById('editGaleriImgFile');
            if (fileInput) fileInput.value = '';
            const pickerEl = document.getElementById('editGaleriImgPicker');
            if (pickerEl) {
                const matchedOpt = Array.from(pickerEl.options).find(opt => opt.value === item.img);
                pickerEl.value = matchedOpt ? item.img : '';
            }
            const labelEl = document.getElementById('editGaleriFileLabel');
            if (labelEl) labelEl.textContent = item.img ? (item.img.split('/').pop() || 'Gambar aktif') : 'Belum ada berkas dipilih';

            updateGaleriLivePreview();
            openGaleriEditorView();
            setTimeout(() => document.getElementById('editGaleriTitle')?.focus(), 100);
        }

        async function saveGaleriEditorData(e) {
            if (e) e.preventDefault();

            const id = document.getElementById('editGaleriId').value.trim();
            const title = document.getElementById('editGaleriTitle').value.trim();
            const cat = document.getElementById('editGaleriCat').value;
            const badge = document.getElementById('editGaleriBadge').value.trim();
            const desa = document.getElementById('editGaleriDesa').value.trim();
            const desc = document.getElementById('editGaleriDesc').value.trim();
            const imgUrl = document.getElementById('editGaleriImgUrl').value.trim();
            const fileInput = document.getElementById('editGaleriImgFile');
            const hasFile = Boolean(fileInput && fileInput.files && fileInput.files[0]);

            if (!title || !desa || !desc) {
                alert('Judul foto, Desa/Lokasi, dan Deskripsi singkat wajib diisi.');
                return;
            }
            if (!id && !hasFile && !imgUrl) {
                alert('Silakan unggah foto baru atau isi URL/path gambar terlebih dahulu.');
                return;
            }

            const formData = new FormData();
            if (id) formData.append('id', id);
            formData.append('title', title);
            formData.append('cat', cat);
            formData.append('badge', badge);
            formData.append('desa', desa);
            formData.append('desc', desc);
            formData.append('img', imgUrl);
            if (hasFile) {
                formData.append('img_file', fileInput.files[0]);
            }

            const btn = document.getElementById('btnSaveGaleriEditor');
            const originalHtml = btn ? btn.innerHTML : 'Simpan Foto Galeri';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';
            }

            try {
                const res = await fetch('/admin/descan-galeri/save', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: formData
                });
                const data = await res.json();

                if (res.ok && data.success) {
                    DESCAN_GALERI_ITEMS = Array.isArray(data.items) ? data.items : DESCAN_GALERI_ITEMS;
                    renderAdminGaleriGrid();
                    closeGaleriEditor();
                    showToast(data.message || 'Foto Galeri berhasil disimpan!');
                } else {
                    alert(data.message || 'Gagal menyimpan Foto Galeri.');
                }
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan koneksi saat menyimpan Foto Galeri.');
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                }
            }
        }

        async function deleteGaleriById(id) {
            const item = (DESCAN_GALERI_ITEMS || []).find(entry => String(entry.id) === String(id));
            const label = item?.title || id;
            const ok = await showAdminConfirm(`Foto galeri "${label}" akan dihapus dari halaman /descan.`, {
                title: 'Hapus Foto Galeri?',
                confirmText: 'Ya, Hapus Foto',
                variant: 'danger',
                icon: 'bi-trash3'
            });
            if (!ok) return;

            try {
                const res = await fetch(`/admin/descan-galeri/${encodeURIComponent(id)}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                const data = await res.json();

                if (res.ok && data.success) {
                    DESCAN_GALERI_ITEMS = Array.isArray(data.items) ? data.items : DESCAN_GALERI_ITEMS;
                    renderAdminGaleriGrid();
                    showToast(data.message || 'Foto galeri berhasil dihapus!');
                } else {
                    alert(data.message || 'Gagal menghapus foto galeri.');
                }
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan jaringan saat menghapus foto galeri.');
            }
        }

        async function resetDescanGaleriData() {
            const ok = await showAdminConfirm('Kembalikan seluruh daftar Galeri Desa Cantik ke 8 dokumentasi bawaan BPS?', {
                title: 'Reset Galeri ke Default?',
                confirmText: 'Ya, Reset Galeri',
                variant: 'warning',
                icon: 'bi-arrow-counterclockwise'
            });
            if (!ok) return;

            const btn = document.getElementById('btnResetDescanGaleri');
            const originalHtml = btn ? btn.innerHTML : 'Reset Default';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Mereset...';
            }

            try {
                const res = await fetch('/admin/descan-galeri/reset', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                const data = await res.json();

                if (res.ok && data.success) {
                    DESCAN_GALERI_ITEMS = Array.isArray(data.items) ? data.items : [];
                    renderAdminGaleriGrid();
                    showToast(data.message || 'Galeri berhasil dikembalikan ke bawaan BPS.');
                } else {
                    alert(data.message || 'Gagal mereset Galeri.');
                }
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan jaringan saat mereset Galeri.');
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                }
            }
        }
    </script>

    <!-- Aesthetic Unified Admin Dialog Modal (Pengganti alert / confirm / prompt bawaan browser) -->
    <div class="modal fade" id="adminAestheticDialogModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 410px;">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-body p-4 text-center">
                    <div id="adminDialogIconWrap" class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 58px; height: 58px; background: #ecfdf5; color: #059669;">
                        <i id="adminDialogIcon" class="bi bi-info-circle-fill fs-3"></i>
                    </div>
                    <h5 id="adminDialogTitle" class="fw-black text-dark mb-1.5" style="font-size: 17px;">Konfirmasi</h5>
                    <p id="adminDialogMessage" class="text-secondary small mb-0" style="line-height: 1.55;"></p>
                    <div id="adminDialogInputWrap" class="mt-3 text-start d-none">
                        <input type="text" id="adminDialogInput" class="form-control rounded-3 fw-semibold py-2 px-3 border-secondary-subtle" placeholder="">
                    </div>
                    <div class="d-flex align-items-center justify-content-center gap-2 mt-4">
                        <button type="button" id="adminDialogCancelBtn" class="btn btn-light border rounded-pill px-4 py-2 fw-bold text-secondary flex-grow-1" style="font-size: 12.5px;">Batal</button>
                        <button type="button" id="adminDialogConfirmBtn" class="btn btn-emerald rounded-pill px-4 py-2 fw-bold flex-grow-1 shadow-2xs" style="font-size: 12.5px;">OK</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function initAdminAestheticDialogs() {
            const modalEl = document.getElementById('adminAestheticDialogModal');
            if (!modalEl || typeof bootstrap === 'undefined') return;

            const bsModal = new bootstrap.Modal(modalEl);
            const iconWrap = document.getElementById('adminDialogIconWrap');
            const iconEl = document.getElementById('adminDialogIcon');
            const titleEl = document.getElementById('adminDialogTitle');
            const msgEl = document.getElementById('adminDialogMessage');
            const inputWrap = document.getElementById('adminDialogInputWrap');
            const inputEl = document.getElementById('adminDialogInput');
            const cancelBtn = document.getElementById('adminDialogCancelBtn');
            const confirmBtn = document.getElementById('adminDialogConfirmBtn');

            const VARIANT_STYLES = {
                info: { bg: '#ecfdf5', color: '#059669', btnClass: 'btn btn-emerald rounded-pill px-4 py-2 fw-bold flex-grow-1 shadow-2xs', defaultIcon: 'bi-info-circle-fill' },
                warning: { bg: '#fef3c7', color: '#d97706', btnClass: 'btn btn-warning text-white rounded-pill px-4 py-2 fw-bold flex-grow-1 shadow-2xs', defaultIcon: 'bi-exclamation-triangle-fill' },
                danger: { bg: '#ffe4e6', color: '#e11d48', btnClass: 'btn btn-danger rounded-pill px-4 py-2 fw-bold flex-grow-1 shadow-2xs', defaultIcon: 'bi-shield-exclamation' }
            };

            function openDialog(opts) {
                return new Promise((resolve) => {
                    const variant = VARIANT_STYLES[opts.variant || 'info'] || VARIANT_STYLES.info;
                    iconWrap.style.background = variant.bg;
                    iconWrap.style.color = variant.color;
                    iconEl.className = `bi ${opts.icon || variant.defaultIcon} fs-3`;
                    titleEl.textContent = opts.title || 'Informasi';
                    msgEl.textContent = opts.message || '';

                    confirmBtn.className = variant.btnClass;
                    confirmBtn.textContent = opts.confirmText || 'Ya, Lanjutkan';
                    cancelBtn.textContent = opts.cancelText || 'Batal';
                    cancelBtn.classList.toggle('d-none', Boolean(opts.hideCancel));

                    if (opts.isPrompt) {
                        inputWrap.classList.remove('d-none');
                        inputEl.value = opts.defaultValue || '';
                        inputEl.placeholder = opts.placeholder || '';
                    } else {
                        inputWrap.classList.add('d-none');
                    }

                    let settled = false;
                    const cleanup = (result) => {
                        if (settled) return;
                        settled = true;
                        confirmBtn.onclick = null;
                        cancelBtn.onclick = null;
                        modalEl.removeEventListener('hidden.bs.modal', onHidden);
                        resolve(result);
                    };
                    const onHidden = () => cleanup(opts.isPrompt ? null : false);

                    confirmBtn.onclick = () => {
                        const val = opts.isPrompt ? inputEl.value : true;
                        bsModal.hide();
                        cleanup(val);
                    };
                    cancelBtn.onclick = () => {
                        bsModal.hide();
                        cleanup(opts.isPrompt ? null : false);
                    };

                    modalEl.addEventListener('hidden.bs.modal', onHidden, { once: true });
                    bsModal.show();
                    if (opts.isPrompt) {
                        setTimeout(() => { inputEl.focus(); inputEl.select(); }, 180);
                    }
                });
            }

            window.showAdminAlert = (message, opts = {}) => openDialog({
                title: opts.title || 'Perhatian',
                message: String(message || ''),
                confirmText: opts.confirmText || 'Mengerti',
                variant: opts.variant || 'warning',
                icon: opts.icon || 'bi-exclamation-circle-fill',
                hideCancel: true
            });

            window.showAdminConfirm = (message, opts = {}) => openDialog({
                title: opts.title || 'Konfirmasi Tindakan',
                message: String(message || ''),
                confirmText: opts.confirmText || 'Ya, Lanjutkan',
                cancelText: opts.cancelText || 'Batal',
                variant: opts.variant || 'warning',
                icon: opts.icon || 'bi-question-circle-fill',
                hideCancel: false
            });

            window.showAdminPrompt = (message, defaultValue = '', opts = {}) => openDialog({
                title: opts.title || 'Masukkan Data',
                message: String(message || ''),
                defaultValue,
                placeholder: opts.placeholder || '',
                confirmText: opts.confirmText || 'Simpan',
                cancelText: opts.cancelText || 'Batal',
                variant: opts.variant || 'info',
                icon: opts.icon || 'bi-pencil-square',
                isPrompt: true,
                hideCancel: false
            });

            window.confirmAdminFormSubmit = function(e, form, opts = {}) {
                if (e) e.preventDefault();
                window.showAdminConfirm(opts.message || 'Apakah Anda yakin ingin melanjutkan?', opts).then(ok => {
                    if (ok && form) form.submit();
                });
                return false;
            };

            // Fallback: replace native browser alert() across admin scripts with aesthetic modal
            window.alert = function(msg) {
                window.showAdminAlert(msg);
            };
        })();

        // =========================================================================
        // MANAJEMEN SECTION BERANDA (/portal) DI MENU ATUR LAYOUT & IMAGE
        // =========================================================================
        let PORTAL_SHOWCASE_ITEMS = @json($portalShowcaseList ?? []);

        function switchLayoutSubTab(sub) {
            const panelShowcase = document.getElementById('subPanelShowcase');
            const panelGaleri = document.getElementById('subPanelGaleri');
            const btnShowcase = document.getElementById('btnSubTabShowcase');
            const btnGaleri = document.getElementById('btnSubTabGaleri');
            if (!panelShowcase || !panelGaleri) return;

            if (sub === 'galeri') {
                panelShowcase.style.display = 'none';
                panelGaleri.style.display = 'block';
                if (btnShowcase) btnShowcase.className = 'btn btn-sm btn-light border rounded-pill px-3.5 py-1.5 fw-semibold text-secondary d-inline-flex align-items-center gap-1.5';
                if (btnGaleri) btnGaleri.className = 'btn btn-sm btn-emerald rounded-pill px-3.5 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5';
            } else {
                panelShowcase.style.display = 'block';
                panelGaleri.style.display = 'none';
                if (btnShowcase) btnShowcase.className = 'btn btn-sm btn-emerald rounded-pill px-3.5 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5';
                if (btnGaleri) btnGaleri.className = 'btn btn-sm btn-light border rounded-pill px-3.5 py-1.5 fw-semibold text-secondary d-inline-flex align-items-center gap-1.5';
            }
        }

        function openShowcaseEditorView() {
            const dir = document.getElementById('showcaseDirectoryView');
            const ed = document.getElementById('showcaseEditorView');
            if (dir) dir.style.display = 'none';
            if (ed) ed.style.display = 'block';
        }

        function closeShowcaseEditor() {
            const dir = document.getElementById('showcaseDirectoryView');
            const ed = document.getElementById('showcaseEditorView');
            if (ed) ed.style.display = 'none';
            if (dir) dir.style.display = 'block';
        }

        function onShowcaseFileSelected(input) {
            const labelEl = document.getElementById('editShowcaseFileLabel');
            const previewImg = document.getElementById('showcasePreviewImg');
            if (input && input.files && input.files[0]) {
                const f = input.files[0];
                if (labelEl) labelEl.textContent = f.name;
                const reader = new FileReader();
                reader.onload = e => {
                    if (previewImg && e.target?.result) previewImg.src = e.target.result;
                };
                reader.readAsDataURL(f);
            } else {
                if (labelEl) labelEl.textContent = 'Belum ada berkas foto dipilih';
                updateShowcaseLivePreview();
            }
        }

        function updateShowcaseLivePreview() {
            const title = document.getElementById('editShowcaseTitle')?.value || 'Judul Section';
            const watermark = document.getElementById('editShowcaseWatermark')?.value || '';
            const badge = document.getElementById('editShowcaseBadge')?.value || '';
            const desc = document.getElementById('editShowcaseDesc')?.value || 'Deskripsi singkat potensi desa akan tampil di sini.';
            const imgUrl = document.getElementById('editShowcaseImgUrl')?.value?.trim() || '/images/jadesta/danau_biru_walasiho.jpg';
            const fileInput = document.getElementById('editShowcaseImgFile');

            const titleEl = document.getElementById('showcasePreviewTitle');
            const wmEl = document.getElementById('showcasePreviewWatermark');
            const badgeEl = document.getElementById('showcasePreviewBadge');
            const descEl = document.getElementById('showcasePreviewDesc');
            const imgEl = document.getElementById('showcasePreviewImg');

            if (titleEl) titleEl.textContent = title;
            if (wmEl) {
                wmEl.textContent = watermark;
                wmEl.style.display = watermark ? 'block' : 'none';
            }
            if (badgeEl) {
                badgeEl.textContent = badge;
                badgeEl.style.display = badge ? 'inline-block' : 'none';
            }
            if (descEl) descEl.textContent = desc;
            if (imgEl && (!fileInput || !fileInput.files || !fileInput.files.length)) {
                imgEl.src = imgUrl;
            }
        }

        function openNewShowcaseEditor() {
            switchAdminTab('galeri', true);
            switchLayoutSubTab('showcase');
            document.getElementById('showcaseEditorTitle').textContent = 'Tambah Section Beranda Baru';
            document.getElementById('editShowcaseId').value = '';
            document.getElementById('editShowcaseTitle').value = '';
            document.getElementById('editShowcaseWatermark').value = '';
            document.getElementById('editShowcaseBadge').value = '';
            document.getElementById('editShowcaseGlow').value = 'emerald';
            document.getElementById('editShowcaseDesc').value = '';
            document.getElementById('editShowcaseImgUrl').value = '/images/jadesta/danau_biru_walasiho.jpg';

            const fileInput = document.getElementById('editShowcaseImgFile');
            if (fileInput) fileInput.value = '';
            const labelEl = document.getElementById('editShowcaseFileLabel');
            if (labelEl) labelEl.textContent = 'Belum ada berkas foto dipilih';

            updateShowcaseLivePreview();
            openShowcaseEditorView();
            setTimeout(() => document.getElementById('editShowcaseTitle')?.focus(), 100);
        }

        function editShowcaseById(id) {
            const item = PORTAL_SHOWCASE_ITEMS.find(x => String(x.id) === String(id));
            if (!item) {
                showAdminAlert('Data Tidak Ditemukan', 'Item section tidak ditemukan.', 'warning');
                return;
            }
            switchAdminTab('galeri', true);
            switchLayoutSubTab('showcase');
            document.getElementById('showcaseEditorTitle').textContent = 'Edit Section: ' + (item.title || '');
            document.getElementById('editShowcaseId').value = item.id || '';
            document.getElementById('editShowcaseTitle').value = item.title || '';
            document.getElementById('editShowcaseWatermark').value = item.watermark || '';
            document.getElementById('editShowcaseBadge').value = item.badge || '';
            document.getElementById('editShowcaseGlow').value = item.glow || 'emerald';
            document.getElementById('editShowcaseDesc').value = item.desc || '';
            document.getElementById('editShowcaseImgUrl').value = item.img || '';

            const fileInput = document.getElementById('editShowcaseImgFile');
            if (fileInput) fileInput.value = '';
            const labelEl = document.getElementById('editShowcaseFileLabel');
            if (labelEl) labelEl.textContent = 'Belum ada berkas foto dipilih';

            updateShowcaseLivePreview();
            openShowcaseEditorView();
        }

        function escapeShowcaseHtml(str) {
            return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        function renderShowcaseCards(items) {
            PORTAL_SHOWCASE_ITEMS = Array.isArray(items) ? items : [];
            const grid = document.getElementById('showcaseGridContainer');
            const empty = document.getElementById('showcaseEmptyState');
            const countEl = document.getElementById('showcaseHeaderCount');
            const badgeEl = document.getElementById('subTabShowcaseBadge');
            if (countEl) countEl.textContent = PORTAL_SHOWCASE_ITEMS.length;
            if (badgeEl) badgeEl.textContent = PORTAL_SHOWCASE_ITEMS.length;

            if (!grid) return;
            if (PORTAL_SHOWCASE_ITEMS.length === 0) {
                grid.innerHTML = '';
                if (empty) empty.style.display = 'block';
                return;
            }
            if (empty) empty.style.display = 'none';

            grid.innerHTML = PORTAL_SHOWCASE_ITEMS.map((sc, idx) => {
                const posLabel = (idx % 2 === 0) ? 'Foto Kiri' : 'Foto Kanan';
                const wmBadge = sc.watermark
                    ? `<span class="badge bg-success text-white rounded-pill fw-bold text-truncate" style="font-size: 9.5px; max-width: 48%;">${escapeShowcaseHtml(sc.watermark)}</span>`
                    : '';
                const smallBadge = sc.badge
                    ? `<div class="text-uppercase fw-bold text-primary mb-1" style="font-size: 10px; letter-spacing: 0.4px;">${escapeShowcaseHtml(sc.badge)}</div>`
                    : '';
                const safeId = escapeShowcaseHtml(sc.id || '');
                return `
                    <div class="col-12 col-sm-6 col-xl-4 showcase-card-col" data-id="${safeId}">
                        <div class="bento-card overflow-hidden h-100 d-flex flex-column">
                            <div class="position-relative" style="aspect-ratio: 16/9; background: #0f172a;">
                                <img src="${escapeShowcaseHtml(sc.img || '/images/jadesta/danau_biru_walasiho.jpg')}"
                                     alt="${escapeShowcaseHtml(sc.title || '')}"
                                     class="w-100 h-100 object-fit-cover"
                                     onerror="this.src='/images/jadesta/danau_biru_walasiho.jpg'">
                                <div class="position-absolute top-0 start-0 end-0 p-2.5 d-flex align-items-center justify-content-between gap-2">
                                    <span class="badge bg-dark bg-opacity-75 text-white border border-white border-opacity-25 rounded-pill font-mono-num" style="font-size: 10px;">
                                        Baris #${idx + 1} · ${posLabel}
                                    </span>
                                    ${wmBadge}
                                </div>
                            </div>
                            <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between gap-2.5 bg-white">
                                <div>
                                    ${smallBadge}
                                    <h6 class="fw-bold text-dark mb-1 text-truncate" title="${escapeShowcaseHtml(sc.title || '')}">${escapeShowcaseHtml(sc.title || '-')}</h6>
                                    <p class="text-muted mb-0" style="font-size: 11.5px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">${escapeShowcaseHtml(sc.desc || '')}</p>
                                </div>
                                <div class="pt-2 border-top d-flex align-items-center gap-2">
                                    <button type="button" onclick="editShowcaseById('${safeId}')" class="btn btn-sm btn-outline-success flex-grow-1 rounded-pill fw-bold py-1 d-flex align-items-center justify-content-center gap-1" style="font-size: 11.5px;">
                                        <i class="bi bi-pencil-square"></i>
                                        <span>Edit</span>
                                    </button>
                                    <button type="button" onclick="deleteShowcaseById('${safeId}')" class="btn btn-sm btn-outline-danger rounded-pill fw-bold px-2.5 py-1 d-flex align-items-center justify-content-center" style="font-size: 11.5px;" title="Hapus Section">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        async function savePortalShowcaseData(e) {
            if (e) e.preventDefault();
            const btn = document.getElementById('btnSaveShowcase');
            const origHtml = btn ? btn.innerHTML : 'Simpan Section';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';
            }

            try {
                const fd = new FormData();
                fd.append('id', document.getElementById('editShowcaseId')?.value || '');
                fd.append('title', document.getElementById('editShowcaseTitle')?.value || '');
                fd.append('watermark', document.getElementById('editShowcaseWatermark')?.value || '');
                fd.append('badge', document.getElementById('editShowcaseBadge')?.value || '');
                fd.append('glow', document.getElementById('editShowcaseGlow')?.value || 'emerald');
                fd.append('desc', document.getElementById('editShowcaseDesc')?.value || '');
                fd.append('img', document.getElementById('editShowcaseImgUrl')?.value || '');
                const fileInput = document.getElementById('editShowcaseImgFile');
                if (fileInput && fileInput.files && fileInput.files[0]) {
                    fd.append('img_file', fileInput.files[0]);
                }

                const res = await fetch('/admin/portal-showcase/save', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: fd
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    renderShowcaseCards(data.items);
                    closeShowcaseEditor();
                    showToast(data.message || 'Section Beranda berhasil disimpan!');
                } else {
                    showAdminAlert('Gagal Menyimpan', data.message || 'Gagal menyimpan section Beranda.', 'danger');
                }
            } catch (err) {
                console.error(err);
                showAdminAlert('Kesalahan Koneksi', 'Terjadi kesalahan koneksi saat menyimpan section.', 'danger');
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = origHtml;
                }
            }
        }

        async function deleteShowcaseById(id) {
            const item = PORTAL_SHOWCASE_ITEMS.find(x => String(x.id) === String(id));
            const ok = await showAdminConfirm(
                `Hapus section "${item?.title || id}" dari halaman Beranda (/portal)?`,
                { title: 'Hapus Section Beranda', confirmText: 'Ya, Hapus', variant: 'danger', icon: 'bi-trash3-fill' }
            );
            if (!ok) return;

            try {
                const res = await fetch('/admin/portal-showcase/' + encodeURIComponent(id), {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    renderShowcaseCards(data.items);
                    showToast(data.message || 'Section berhasil dihapus!');
                } else {
                    showAdminAlert('Gagal Menghapus', data.message || 'Gagal menghapus section.', 'danger');
                }
            } catch (err) {
                console.error(err);
                showAdminAlert('Kesalahan Koneksi', 'Terjadi kesalahan koneksi saat menghapus section.', 'danger');
            }
        }

        async function resetPortalShowcaseData() {
            const ok = await showAdminConfirm(
                'Kembalikan semua item section Beranda (/portal) ke 5 item bawaan?',
                { title: 'Reset Section Beranda', confirmText: 'Ya, Reset', variant: 'warning', icon: 'bi-arrow-counterclockwise' }
            );
            if (!ok) return;

            try {
                const res = await fetch('/admin/portal-showcase/reset', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    renderShowcaseCards(data.items);
                    showToast(data.message || 'Section Beranda dikembalikan ke default!');
                } else {
                    showAdminAlert('Gagal Reset', data.message || 'Gagal mereset section.', 'danger');
                }
            } catch (err) {
                console.error(err);
                showAdminAlert('Kesalahan Koneksi', 'Terjadi kesalahan koneksi saat mereset section.', 'danger');
            }
        }
    </script>
</body>
</html>
