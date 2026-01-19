<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Perawat</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style_perawat.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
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
            <div class="user-info" onclick="openProfileModal()">
                <div class="user-avatar">
                    <img src="{{ asset(Auth::user()->photo ? 'asset/profiles/' . Auth::user()->photo : 'asset/profile_icon.png') }}" alt="User Avatar" id="userAvatarHeader">
                </div>
                <div class="user-details">
                    <span class="user-name">{{ $nama_lengkap }}</span>
                    <span class="user-role">Perawat</span>
                </div>
            </div>
        </div>
    </header>

    <nav class="navigation">
        <a href="{{ route('perawat.dashboard') }}" class="nav-item active">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
                <line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="16" y1="2" x2="16" y2="6"/>
            </svg>
            <span>Jadwal</span>
        </a>
        <a href="{{ route('perawat.pengajuan') }}" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
            <span>Pengajuan Saya</span>
            @if ($total_requests > 0)
                <span class="notification-badge">{{ $total_requests }}</span>
            @endif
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

    <main class="main-content">
        <div class="filter-section">
            <div class="filter-left">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="4 4 20 4 12 13 12 20 8 18 8 13 4 4"/>
                </svg>
                <span>Tampilkan :</span>

            </div>
            <form method="GET" action="{{ route('perawat.dashboard') }}" class="filter-right">
                <input 
                    type="date" 
                    name="start_date" 
                    value="{{ $startDate ?? '' }}"
                    required
                >

                <span style="margin: 0 6px;">–</span>

                <input 
                    type="date" 
                    name="end_date" 
                    value="{{ $endDate ?? '' }}"
                    required
                >

                <button type="submit" class="btn-filter">
                    Filter
                </button>

                @if($startDate && $endDate)
                    <a href="{{ route('perawat.dashboard') }}" class="reset-filter-btn">
                        Reset
                    </a>
                @endif
            </form>


        </div>
        <div class="schedule-section">
            <div class="table-container">
                <table class="schedule-table">
                    <thead>
                        <tr>
                            <th>Perawat</th>
                            <th>Tanggal</th>
                            <th>Shift</th>
                            <th>Waktu</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="scheduleTableBody">
                        @if (count($jadwal_data) > 0)
                            @foreach($jadwal_data as $jadwal)
                            <tr>
                                <td>
                                    <div class="perawat-info">
                                        <div class="perawat-avatar">
                                            <img src="{{ asset('asset/profil_perawat3.png') }}" alt="Avatar">
                                        </div>
                                        <span>{{ $jadwal['perawat_nama'] }}</span>
                                        @if($jadwal['is_mine'])
                                            <span style="color: #3B82F6; font-size: 12px; margin-left: 5px;">(Saya)</span>
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $jadwal['tanggal'] }}</td>
                                <td>
                                    @php
                                        $shiftName = strtolower($jadwal['shift']);
                                        $class = 'shift-default';

                                        if (str_contains($shiftName, 'pagi')) {
                                            $class = 'shift-pagi';
                                        } elseif (str_contains($shiftName, 'siang')) {
                                            $class = 'shift-siang';
                                        } elseif (str_contains($shiftName, 'malam') || str_contains($shiftName, 'ibs')) {
                                            $class = 'shift-malam';
                                        } elseif (str_contains($shiftName, 'libur')) {
                                            $class = 'shift-libur';
                                        }
                                    @endphp

                                    <span class="shift-badge {{ $class }}">
                                        {{ $jadwal['shift'] }}
                                    </span>
                                </td>

                                <td>
                                    <div class="waktu-info">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm4.2 14.2L11 13V7h1.5v5.2l4.5 2.7-.8 1.3z"/>
                                        </svg>
                                        {{ $jadwal['waktu'] }}
                                    </div>
                                </td>
                                <td>
                                    @if($jadwal['is_mine'])
                                        <button class="action-btn primary" onclick="openChangeRequestModal({{ $jadwal['id'] }})" type="button">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                            </svg>
                                            Ajukan Perubahan
                                        </button>
                                    @else
                                        <span style="color: #94A3B8; font-size: 14px;">-</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 20px;">Tidak ada jadwal yang ditemukan.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MODAL AJUKAN PERUBAHAN -->
        <div id="changeRequestModal" class="modal-overlay" style="display: none;">
            <div class="modal-box">
                <h3 class="modal-title">Ajukan Perubahan Jadwal</h3>
                
                <form id="changeRequestForm" action="{{ route('perawat.ajukan') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="scheduleIdInput" name="schedule_id">
                    
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 500;">Alasan Karena:</label>
                        <select name="category" id="categorySelect" class="form-input" onchange="toggleReasonInput()" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #ddd;">
                            <option value="alasan_lain">Alasan Keluarga / Lainnya</option>
                            <option value="sakit">Sakit (Upload Surat Dokter)</option>
                        </select>
                    </div>

                    <div id="containerAlasan">
                        <textarea
                            id="reasonInput"
                            name="reason"
                            placeholder="Jelaskan alasan perubahan..."
                            class="modal-textarea"
                            rows="4"
                            required
                            style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #ddd;"
                        ></textarea>
                    </div>

                    <div id="containerSakit" style="display: none; border: 1px dashed #3B82F6; padding: 15px; border-radius: 8px; background: #eff6ff; margin-top: 15px;">
                        <label style="display: block; margin-bottom: 8px; color: #1e40af; font-weight: 600;">Upload Surat Sakit</label>
                        <input type="file" name="surat_dokter" id="proofFileInput" accept="image/*" style="width: 100%;">
                        <p style="font-size: 11px; color: #64748b; margin-top: 5px;">*Format: JPG, PNG (Maks. 2MB)</p>
                    </div>

                    <div class="modal-actions" style="margin-top: 20px; display: flex; gap: 10px;">
                        <button type="submit" class="btn-submit" style="flex: 1; padding: 10px; background: #10B981; color: white; border: none; border-radius: 6px; cursor: pointer;">Kirim</button>
                        <button type="button" onclick="closeChangeRequestModal()" class="btn-cancel" style="flex: 1; padding: 10px; background: #6B7280; color: white; border: none; border-radius: 6px; cursor: pointer;">Batal</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL PROFIL -->
        <div id="profileModal" class="modal-overlay" style="display: none;">
            <div class="modal-box">
                <h3 class="modal-title">Profil Saya</h3>
                
                <div class="profile-photo-section">
                    <div class="photo-preview">
                        <img src="{{ asset(Auth::user()->photo ? 'asset/profiles/' . Auth::user()->photo : 'asset/profile_icon.png') }}" alt="Preview" id="photoPreview">
                    </div>
                    <form id="changePhotoForm" action="{{ route('perawat.updatePhoto') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="file" id="photoInput" name="photo" accept="image/*" onchange="previewAndSubmitPhoto(event)" style="display: none;">
                        <label for="photoInput" class="upload-btn">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M9 16h6v-6h4l-7-7-7 7h4zm-4 2h14v2H5z"/>
                            </svg>
                            Ganti Foto
                        </label>
                        <p class="upload-hint">Format: JPG, PNG (Max 2MB)</p>
                    </form>
                </div>

                <button onclick="showPasswordForm()" class="profile-action-btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>
                    </svg>
                    Ganti Password
                </button>

                <div class="modal-actions">
                    <button type="button" onclick="closeProfileModal()" class="btn-cancel">Tutup</button>
                </div>
            </div>
        </div>

        <!-- MODAL GANTI PASSWORD -->
        <div id="changePasswordModal" class="modal-overlay" style="display: none;">
            <div class="modal-box">
                <h3 class="modal-title">Ganti Password</h3>
                <form id="changePasswordForm" action="{{ route('perawat.updatePassword') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Password Lama</label>
                        <input type="password" name="current_password" placeholder="Masukkan password lama" required class="form-input">
                    </div>
                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" name="new_password" placeholder="Masukkan password baru (min. 6 karakter)" required class="form-input">
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="new_password_confirmation" placeholder="Konfirmasi password baru" required class="form-input">
                    </div>
                    <div class="modal-actions">
                        <button type="submit" class="btn-submit">Simpan</button>
                        <button type="button" onclick="closePasswordModal()" class="btn-cancel">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        // MODAL AJUKAN PERUBAHAN
        function openChangeRequestModal(scheduleId) {
            document.getElementById('scheduleIdInput').value = scheduleId;
            document.getElementById('changeRequestModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeChangeRequestModal() {
            document.getElementById('changeRequestModal').style.display = 'none';
            document.body.style.overflow = 'auto';
            document.getElementById('changeRequestForm').reset();
            document.getElementById('containerSakit').style.display = 'none';
            document.getElementById('containerAlasan').style.display = 'block';
        }

        function toggleReasonInput() {
            const category = document.getElementById('categorySelect').value;
            const containerAlasan = document.getElementById('containerAlasan');
            const containerSakit = document.getElementById('containerSakit');
            const reasonInput = document.getElementById('reasonInput');
            const proofFileInput = document.getElementById('proofFileInput');

            if (category === 'sakit') {
                containerSakit.style.display = 'block';
                containerAlasan.style.display = 'none';
                proofFileInput.required = true;
                reasonInput.required = false;
                reasonInput.value = "Sakit (Lampiran Surat Terlampir)"; 
            } else {
                containerSakit.style.display = 'none';
                containerAlasan.style.display = 'block';
                proofFileInput.required = false;
                reasonInput.required = true;
                reasonInput.value = ""; 
            }
        }
        // MODAL PROFIL
        function openProfileModal() {
            document.getElementById('profileModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeProfileModal() {
            document.getElementById('profileModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        function previewAndSubmitPhoto(event) {
            const file = event.target.files[0];
            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file maksimal 2MB');
                    event.target.value = '';
                    return;
                }
                
                if (!['image/jpeg', 'image/png', 'image/jpg'].includes(file.type)) {
                    alert('Format file harus JPG atau PNG');
                    event.target.value = '';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('photoPreview').src = e.target.result;
                    document.getElementById('userAvatarHeader').src = e.target.result;
                }
                reader.readAsDataURL(file);
                
                document.getElementById('changePhotoForm').submit();
            }
        }

        // MODAL PASSWORD
        function showPasswordForm() {
            closeProfileModal();
            document.getElementById('changePasswordModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closePasswordModal() {
            document.getElementById('changePasswordModal').style.display = 'none';
            document.body.style.overflow = 'auto';
            document.getElementById('changePasswordForm').reset();
        }

        // CLOSE MODAL WHEN CLICKING OUTSIDE
        window.onclick = function(event) {
            const changeModal = document.getElementById('changeRequestModal');
            const profileModal = document.getElementById('profileModal');
            const passwordModal = document.getElementById('changePasswordModal');
            
            if (event.target == changeModal) {
                closeChangeRequestModal();
            }
            if (event.target == profileModal) {
                closeProfileModal();
            }
            if (event.target == passwordModal) {
                closePasswordModal();
            }
        }
    </script>
</body>
</html>