@php
    $activeMenu = $activeMenu ?? 'beranda';
    $isPortalHome = ($activeMenu !== 'galeri');
@endphp
<!-- FLOATING CAPSULE NAVBAR BERSAMA (PORTAL DESA CANTIK) -->
<header class="fixed top-3 sm:top-5 z-50 left-1/2 -translate-x-1/2 w-[94%] max-w-[880px] transition-all duration-300">
    <div class="navbar-capsule backdrop-blur-xl bg-white/92 border border-slate-200/90 rounded-full px-3.5 sm:px-5 py-2 flex items-center justify-between gap-2 sm:gap-4 shadow-[0_8px_30px_rgb(0,0,0,0.06)] select-none">

        <!-- Logo Descan -->
        <a href="/descan" class="flex items-center gap-2 group shrink-0" title="Beranda Desa Cantik">
            <img src="/images/logo-descan.png" alt="Logo Desa Cantik" class="h-8 w-auto object-contain group-hover:scale-105 transition-transform shrink-0">
            <div class="flex items-center">
                <span class="text-slate-900 font-extrabold text-[15px] sm:text-base tracking-tight group-hover:text-[#1A75BB] transition-colors">Descan</span>
            </div>
        </a>

        <!-- Nav Links: Beranda, Desa Binaan, Tentang, Galeri -->
        <nav id="descanNavLinks" class="hidden md:flex items-center gap-1 shrink-0">
            <a href="{{ $isPortalHome ? '#beranda' : '/descan#beranda' }}"
                @if($isPortalHome) onclick="handleDescanSectionNav(event, 'beranda')" @endif
                class="nav-link {{ $activeMenu === 'beranda' ? 'active' : '' }}">
                <span>Beranda</span>
            </a>
            <a href="{{ $isPortalHome ? '#desa' : '/descan#desa' }}"
                @if($isPortalHome) onclick="handleDescanSectionNav(event, 'desa')" @endif
                class="nav-link {{ $activeMenu === 'desa' ? 'active' : '' }}">
                <span>Desa Binaan</span>
            </a>
            <a href="{{ $isPortalHome ? '#data' : '/descan#data' }}"
                @if($isPortalHome) onclick="handleDescanSectionNav(event, 'data')" @endif
                class="nav-link {{ $activeMenu === 'tentang' ? 'active' : '' }}">
                <span>Tentang</span>
            </a>
            <a href="/descan/galeri" class="nav-link {{ $activeMenu === 'galeri' ? 'active' : '' }}">
                <span>Galeri</span>
            </a>
        </nav>

        <!-- Kanan: Portal Madani & Tombol Login -->
        <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
            <a href="/portal" class="hidden md:inline-flex nav-link-portal" title="Kembali ke Portal Madani">
                <i class="bi bi-arrow-left text-xs text-[#1A75BB]"></i>
                <span>Portal Madani</span>
            </a>
            <a href="/descan/login" class="btn-nav-login">
                <span>Login</span>
            </a>
            <!-- Mobile Toggle Button -->
            <button type="button" onclick="togglePortalPillNav()" class="md:hidden w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center text-lg transition cursor-pointer" aria-label="Toggle Navigation">
                <i class="bi bi-list" id="mobilePortalNavToggleIcon"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Floating Menu Dropdown -->
    <div id="mobilePortalDropdown" class="hidden md:hidden mt-2 p-3 bg-white/95 backdrop-blur-xl border border-slate-200 rounded-2xl shadow-xl space-y-1 animate-in fade-in slide-in-from-top-2 duration-200">
        <a href="{{ $isPortalHome ? '#beranda' : '/descan#beranda' }}"
            @if($isPortalHome) onclick="handleDescanSectionNav(event, 'beranda'); togglePortalPillNav();" @endif
            class="block px-4 py-2.5 rounded-xl {{ $activeMenu === 'beranda' ? 'text-[#1A75BB] bg-[#EFF6FF] font-bold' : 'text-slate-800 hover:text-[#1A75BB] hover:bg-[#EFF6FF] font-semibold' }} text-xs transition">
            Beranda
        </a>
        <a href="{{ $isPortalHome ? '#desa' : '/descan#desa' }}"
            @if($isPortalHome) onclick="handleDescanSectionNav(event, 'desa'); togglePortalPillNav();" @endif
            class="block px-4 py-2.5 rounded-xl {{ $activeMenu === 'desa' ? 'text-[#1A75BB] bg-[#EFF6FF] font-bold' : 'text-slate-800 hover:text-[#1A75BB] hover:bg-[#EFF6FF] font-semibold' }} text-xs transition">
            Desa Binaan
        </a>
        <a href="{{ $isPortalHome ? '#data' : '/descan#data' }}"
            @if($isPortalHome) onclick="handleDescanSectionNav(event, 'data'); togglePortalPillNav();" @endif
            class="block px-4 py-2.5 rounded-xl {{ $activeMenu === 'tentang' ? 'text-[#1A75BB] bg-[#EFF6FF] font-bold' : 'text-slate-800 hover:text-[#1A75BB] hover:bg-[#EFF6FF] font-semibold' }} text-xs transition">
            Tentang
        </a>
        <a href="/descan/galeri" onclick="togglePortalPillNav();" class="block px-4 py-2.5 rounded-xl {{ $activeMenu === 'galeri' ? 'text-[#1A75BB] bg-[#EFF6FF] font-bold' : 'text-slate-800 hover:text-[#1A75BB] hover:bg-[#EFF6FF] font-semibold' }} text-xs transition">
            Galeri
        </a>
        <div class="border-t border-slate-100 pt-1.5 mt-1 space-y-1.5">
            <a href="/portal" onclick="togglePortalPillNav()" class="block px-4 py-2.5 rounded-xl text-slate-700 hover:text-[#1A75BB] hover:bg-[#EFF6FF] font-semibold text-xs transition flex items-center justify-between">
                <span>Portal Madani</span>
                <i class="bi bi-arrow-left text-xs text-[#1A75BB]"></i>
            </a>
            <a href="/descan/login" onclick="togglePortalPillNav()" class="w-full text-center block px-4 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold text-xs transition shadow-xs">
                Login
            </a>
        </div>
    </div>
</header>
<script>
    if (typeof window.togglePortalPillNav !== 'function') {
        window.togglePortalPillNav = function () {
            const dropdown = document.getElementById('mobilePortalDropdown');
            const icon = document.getElementById('mobilePortalNavToggleIcon');
            if (!dropdown) return;
            const isHidden = dropdown.classList.contains('hidden');
            dropdown.classList.toggle('hidden', !isHidden);
            if (icon) {
                icon.classList.toggle('bi-list', !isHidden);
                icon.classList.toggle('bi-x-lg', isHidden);
            }
        };
    }
</script>
