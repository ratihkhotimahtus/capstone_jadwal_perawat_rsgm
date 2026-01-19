<nav class="navigation">
    @if(auth()->user()->posisi == 'kepala perawat')
        <!-- Navigasi Kepala Perawat -->
        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
            <span>Jadwal</span>
        </a>
        <a href="{{ route('admin.pengajuan') }}" class="nav-item {{ request()->routeIs('admin.pengajuan') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
            <span>Pengajuan</span>
        </a>
        <a href="{{ route('admin.kelola.jadwal') }}" class="nav-item {{ request()->routeIs('admin.kelola.jadwal') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 20h9"/>
                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
            </svg>
            <span>Edit Jadwal</span>
        </a>
        <a href="{{ route('admin.tambah.perawat') }}" class="nav-item {{ request()->routeIs('admin.tambah.perawat') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="8.5" cy="7" r="4"/>
                <line x1="20" y1="8" x2="20" y2="14"/>
            </svg>
            <span>Daftar Perawat</span>
        </a>
        
        <!-- ⭐ TAMBAHKAN MENU BARU INI -->
        <a href="{{ route('admin.rekap.kehadiran') }}" class="nav-item {{ request()->routeIs('admin.rekap.kehadiran') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 3v18h18"/>
                <path d="M18 17V9"/>
                <path d="M13 17V5"/>
                <path d="M8 17v-3"/>
            </svg>
            <span>Rekap Kehadiran</span>
        </a>

    @elseif(auth()->user()->posisi == 'direktur')
        <!-- Navigasi Direktur -->
        <a href="{{ route('direktur.dashboard') }}" class="nav-item {{ request()->routeIs('direktur.dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('direktur.pengajuan') }}" class="nav-item {{ request()->routeIs('direktur.pengajuan') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
            <span>Pengajuan</span>
        </a>
        <a href="{{ route('direktur.perawat') }}" class="nav-item {{ request()->routeIs('direktur.perawat') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="8.5" cy="7" r="4"/>
            </svg>
            <span>Daftar Perawat</span>
        </a>
        
        <!-- ⭐ TAMBAHKAN MENU BARU INI -->
        <a href="{{ route('direktur.rekap.kehadiran') }}" class="nav-item {{ request()->routeIs('direktur.rekap.kehadiran') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 3v18h18"/>
                <path d="M18 17V9"/>
                <path d="M13 17V5"/>
                <path d="M8 17v-3"/>
            </svg>
            <span>Rekap Kehadiran</span>
        </a>
    @endif

    <!-- Logout Button -->
    <form action="{{ route('logout') }}" method="POST" style="margin-left: auto;">
        @csrf
        <button type="submit" class="nav-item logout-btn" style="border: none; background: none; cursor: pointer;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                <path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.59L17 17l5-5z"/>
            </svg>
            <span>Keluar</span>
        </button>
    </form>
</nav>