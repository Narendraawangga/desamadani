<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Publikasi Desa &amp; Spreadsheet 3 Periode - Desa Cantik Kolaka Utara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="/vendor/chart.umd.min.js"></script>
    <script>
        if (typeof Chart === 'undefined') {
            document.write('<script src="https://cdn.jsdelivr.net/npm/chart.js"><\/script>');
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #F7F7F5;
            color: #262626;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <!-- Top Header Bar -->
    <header class="bg-white/95 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-40">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-3.5 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-2 bg-slate-50 border border-slate-200 px-2.5 py-1 rounded-xl">
                    <img src="/images/logo_kolaka_utara.png" alt="Pemkab Kolaka Utara" class="h-7 w-auto object-contain">
                    <div class="h-4 w-[1px] bg-slate-300"></div>
                    <img src="/images/logo_bps.png" alt="BPS Kolut" class="h-6 w-auto object-contain">
                </div>
                <div>
                    <div class="text-sm sm:text-base font-black text-slate-900 leading-tight">Data Publikasi Desa &amp; Spreadsheet 3 Periode</div>
                    <div class="text-[11px] text-slate-500 font-medium">Desa Cantik • BPS Kabupaten Kolaka Utara</div>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="javascript:history.back()" class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition flex items-center gap-1.5">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali</span>
                </a>
                <a href="/descan" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-xs">
                    <i class="bi bi-house-door-fill"></i>
                    <span>Dashboard Descan</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Statistik Explorer Content -->
    <main class="flex-1 w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-6 sm:py-8">
        <div id="dedicatedStatistikExplorerMount"></div>
    </main>

    <footer class="bg-white border-t border-slate-200 py-5 text-center text-xs text-slate-500">
        © 2026 Desa Cantik • BPS Kabupaten Kolaka Utara &amp; Pemerintah Kabupaten Kolaka Utara
    </footer>

    <script src="/js/descan-beranda-widgets.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const params = new URLSearchParams(window.location.search);
            const statKey = params.get('stat') || 'umur_rentang';
            const theme = params.get('theme') || 'descan';
            if (window.DescanBerandaWidgets && window.DescanBerandaWidgets.renderExplorerPage) {
                window.DescanBerandaWidgets.renderExplorerPage('dedicatedStatistikExplorerMount', {
                    theme: theme,
                    statKey: statKey
                });
            }
        });
    </script>
</body>
</html>
