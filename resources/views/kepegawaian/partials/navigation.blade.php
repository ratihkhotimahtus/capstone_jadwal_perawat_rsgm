<nav class="navigation">
    
    <a href="{{ route('kepegawaian.dashboard') }}" class="nav-item {{ request()->routeIs('kepegawaian.dashboard') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
            <circle cx="8.5" cy="7" r="4"/>
            <line x1="20" y1="8" x2="20" y2="14"/>
            <line x1="23" y1="11" x2="17" y2="11"/>
        </svg>
        <span>Daftar Perawat</span>
    </a>

    <a href="{{ route('kepegawaian.jadwal') }}" class="nav-item {{ request()->routeIs('kepegawaian.jadwal') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
            <line x1="3" y1="10" x2="21" y2="10"/>
            <line x1="8" y1="2" x2="8" y2="6"/>
            <line x1="16" y1="2" x2="16" y2="6"/>
        </svg>
        <span>Jadwal Perawat</span>
    </a>
    
    <a href="{{ route('kepegawaian.pengajuan') }}" class="nav-item {{ request()->routeIs('kepegawaian.pengajuan') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
        </svg>
        <span>Pengajuan</span>
    </a>

    <!-- ⭐ MENU BARU: Rekap Kehadiran -->
    <a href="{{ route('kepegawaian.rekap.kehadiran') }}" class="nav-item {{ request()->routeIs('kepegawaian.rekap.kehadiran') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 3v18h18"/>
            <path d="M18 17V9"/>
            <path d="M13 17V5"/>
            <path d="M8 17v-3"/>
        </svg>
        <span>Rekap Kehadiran</span>
    </a>

    <a href="{{ route('logout') }}" class="nav-item logout-btn" 
        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
            <path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.59L17 17l5-5z"/>
            <path d="M4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/>
        </svg>
        <span>Keluar</span>
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</nav>
