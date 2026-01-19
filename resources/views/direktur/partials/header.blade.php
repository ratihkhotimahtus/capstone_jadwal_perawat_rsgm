{{-- File: resources/views/direktur/partials/header.blade.php --}}
<header class="header">
    <div class="header-left">
        <div class="logo-section">
            <img src="{{ asset('asset/logo_rsgm.png') }}" alt="Logo">
            <div class="system-info">
                <h1>Sistem Jadwal Perawat</h1>
                <p>Rumah Sakit Gigi dan Mulut Unimus</p>
            </div>
        </div>
    </div>
    <div class="header-right">
        <div class="user-info">
            <div class="user-avatar">
                <img src="{{ asset('asset/profil_perawat3.png') }}" alt="Avatar">
            </div>
            <div class="user-details">
                <span class="user-name">{{ Auth::user()->nama_lengkap }}</span>
                <span class="user-role">Direktur</span>
            </div>
        </div>
    </div>
</header>