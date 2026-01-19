<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Saya</title>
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
            <div class="user-info">
                <div class="user-avatar">
                    <img src="{{ asset('asset/profil_perawat3.png') }}" alt="User Avatar">
                </div>
                <div class="user-details">
                    <span class="user-name">{{ $nama_lengkap }}</span>
                    <span class="user-role">Perawat</span>
                </div>
            </div>
        </div>
    </header>

    <nav class="navigation">
        <a href="{{ route('perawat.dashboard') }}" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
                <line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="16" y1="2" x2="16" y2="6"/>
            </svg>
            <span>Jadwal</span>
        </a>
        <a href="{{ route('perawat.pengajuan') }}" class="nav-item active">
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
            <div class="filter-right">
                <input type="date" id="filterDateInput" style="display: none;">
                <label for="filterDateInput">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                    </svg>
                </label>
            </div>
        </div>

        <div class="schedule-section">
            <h3>Pengajuan Saya</h3>
            <button class="btn-plus-corner" onclick="openRequestForm()" title="Buat Pengajuan Baru">
                <i class="fas fa-plus"></i>
            </button>
            <div class="requests-list">
                @if ($requests->count() > 0)
                    @foreach($requests as $row)
                        <div class="request-card" data-date="{{ $row->schedule_date }}">
                            <div class="request-header">
                                <div class="request-info">
                                    <div class="perawat-info">
                                        <div class="perawat-avatar">
                                            <img src="{{ asset('asset/profil_perawat3.png') }}" alt="Avatar">
                                        </div>
                                        <span>{{ $nama_lengkap }}</span>
                                    </div>
                                    <div class="request-details">
                                        <p>{{ date('d/m/Y', strtotime($row->schedule_date)) }} | {{ date('H:i', strtotime($row->start_time)) }} - {{ date('H:i', strtotime($row->end_time)) }}</p>
                                    </div>
                                </div>
                                <div style="display: flex; flex-direction: column; gap: 8px; align-items: flex-end;">
                                    <span class="status-badge {{ strtolower(str_replace(' ', '-', $row->request_status)) }}">
                                        {{ $row->request_status }}
                                    </span>
                                    
                                    {{-- Tombol Cetak Surat jika sudah disetujui --}}
                                    @if($row->approved_by_kepala_perawat === 'disetujui' && $row->approved_by_direktur === 'disetujui')
                                        <form action="{{ route('perawat.cetak.surat', $row->id) }}" method="GET" target="_blank" style="margin: 0;">
                                            <button type="submit" class="btn-cetak-surat">
                                                <i class="fas fa-print"></i> Cetak Surat
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            <div class="request-body">
                                @if($row->source === 'old')
                                    <p><strong>Alasan:</strong> {{ $row->request_reason }}</p>
                                @endif

                                
                                {{-- Tombol Lihat Surat Dokter (Popup) --}}
                                @if(!empty($row->proof_file))
                                    <div class="surat-sakit-wrapper">
                                        <button
                                            type="button"
                                            class="btn-surat-sakit"
                                            onclick="openSurat('{{ asset('asset/surat_dokter/' . $row->proof_file) }}')">
                                            <i class="fas fa-file-medical"></i>
                                            <span>Lihat Surat Dokter</span>
                                        </button>
                                    </div>
                                @endif

                                {{-- Tanda Pembeda Jenis Request --}}
                                <div style="margin-top: 12px; margin-bottom: 12px;">
                                    @if(isset($row->source) && $row->source === 'new')
                                        <span style="background: #DCFCE7; color: #15803D; padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                            <i class="fas fa-calendar-plus"></i> Request Jadwal Baru
                                        </span>
                                    @else
                                        <span style="background: #DBEAFE; color: #1E40AF; padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                            <i class="fas fa-exchange-alt"></i> Pengajuan Perubahan Jadwal
                                        </span>
                                    @endif
                                </div>

                                {{-- Status Approval Detail --}}
                                <div class="approval-status">
                                    <div class="approval-item">
                                        @if($row->approved_by_kepala_perawat === 'disetujui')
                                            <i class="fas fa-check-circle" style="color: #10B981;"></i>
                                            <span style="color: #10B981;">Kepala Perawat: Disetujui</span>
                                        @elseif($row->approved_by_kepala_perawat === 'ditolak')
                                            <i class="fas fa-times-circle" style="color: #EF4444;"></i>
                                            <span style="color: #EF4444;">Kepala Perawat: Ditolak</span>
                                        @else
                                            <i class="fas fa-clock" style="color: #F59E0B;"></i>
                                            <span style="color: #F59E0B;">Kepala Perawat: Menunggu</span>
                                        @endif
                                    </div>
                                    
                                    {{-- Hanya tampilkan status Direktur untuk request LAMA --}}
                                    @if(!isset($row->source) || $row->source === 'old')
                                        <div class="approval-item">
                                            @if($row->approved_by_direktur === 'disetujui')
                                                <i class="fas fa-check-circle" style="color: #10B981;"></i>
                                                <span style="color: #10B981;">Direktur: Disetujui</span>
                                            @elseif($row->approved_by_direktur === 'ditolak')
                                                <i class="fas fa-times-circle" style="color: #EF4444;"></i>
                                                <span style="color: #EF4444;">Direktur: Ditolak</span>
                                            @else
                                                <i class="fas fa-clock" style="color: #F59E0B;"></i>
                                                <span style="color: #F59E0B;">Direktur: Menunggu</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p style="text-align: center; color: #666; padding: 20px;">Tidak ada pengajuan yang ditemukan.</p>
                @endif
            </div>
        </div>
    </main>

    <!-- MODAL SURAT SAKIT -->
    <div id="modalSurat" class="modal-surat">
        <div class="modal-surat-content">
            <span class="modal-close" onclick="closeSurat()">&times;</span>
            <img id="imgSurat" src="" alt="Surat Sakit">
            <button class="btn-tutup-modal" onclick="closeSurat()">Tutup</button>
        </div>
    </div>

    <!-- FLOATING BUTTON UNTUK BUAT PENGAJUAN BARU -->
    <button class="fab-button" onclick="openRequestForm()" title="Request Jadwal">
        <i class="fas fa-plus"></i>
    </button>

    <!-- MODAL REQUEST FORM -->
    <div id="modalRequestForm" class="modal-request">
        <div class="modal-request-content">
            <div class="modal-header">
                <h3>Request Jadwal</h3>
                <span class="modal-close" onclick="closeRequestForm()">&times;</span>
            </div>
            
            <form action="{{ route('perawat.request.jadwal') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="schedule_date">Tanggal <span class="required">*</span></label>
                    <input type="date" name="schedule_date" id="schedule_date" required>
                </div>
                
                <div class="form-group">
                    <label for="shift_id">Shift <span class="required">*</span></label>
                    <select name="shift_id" id="shift_id" required>
                        <option value="">-- Pilih Shift --</option>
                        <option value="AP">AP (Poli Pagi/OK)</option>
                        <option value="S1">S1 (Poli, Anamnesa, Nurse Station, Konditional)</option>
                        <option value="S">S (Poli Siang)</option>
                        <option value="B">B (Poli, Anamnesa, Nurse Station, Konditional)</option>
                    </select>
                </div>
                
                
                
                <div class="form-actions">
                    <button type="button" class="btn-cancel" onclick="closeRequestForm()">Batal</button>
                    <button type="submit" class="btn-submit">Kirim Pengajuan</button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .btn-cetak-surat {
            padding: 8px 16px;
            background: #F59E0B;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s;
        }
        
        .btn-cetak-surat:hover {
            background: #D97706;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        }

        /* ================================
            Tombol Lihat Surat Sakit
            ================================ */
        .surat-sakit-wrapper {
            margin-top: 12px;
        }

        .btn-surat-sakit {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            background: linear-gradient(135deg, #38bdf8, #0ea5e9);
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            border-radius: 10px;
            text-decoration: none;
            box-shadow: 0 4px 10px rgba(14, 165, 233, 0.35);
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
        }

        .btn-surat-sakit i {
            font-size: 14px;
        }

        .btn-surat-sakit:hover {
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 8px 18px rgba(14, 165, 233, 0.45);
        }

        /* =========================
            Modal Surat Sakit
            ========================= */
        .modal-surat {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        .modal-surat-content {
            background: #ffffff;
            padding: 20px;
            border-radius: 14px;
            max-width: 520px;
            width: 90%;
            text-align: center;
            position: relative;
            animation: zoomIn 0.2s ease;
        }

        .modal-surat-content img {
            width: 100%;
            max-height: 400px;
            object-fit: contain;
            border-radius: 10px;
            margin-bottom: 16px;
        }

        .modal-close {
            position: absolute;
            top: 12px;
            right: 14px;
            font-size: 22px;
            cursor: pointer;
            color: #555;
        }

        .btn-tutup-modal {
            padding: 8px 18px;
            background: #ef4444;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-tutup-modal:hover {
            background: #dc2626;
        }

        @keyframes zoomIn {
            from {
                transform: scale(0.9);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .approval-status {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #E5E7EB;
        }
        
        .approval-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
        }
        
        .approval-item i {
            font-size: 16px;
        }

        .schedule-section {
            position: relative;
        }

        .btn-plus-corner {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #10B981, #059669);
            color: white;
            border: none;
            border-radius: 50%;
            font-size: 20px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
        }

        .btn-plus-corner:hover {
            transform: scale(1.1) rotate(90deg);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.4);
        }

        .btn-plus-corner:active {
            transform: scale(0.95);
        }

        /* ========================================
           MODAL REQUEST FORM
           ======================================== */
        .modal-request {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            overflow-y: auto;
            padding: 20px;
        }

        .modal-request-content {
            background: #ffffff;
            padding: 0;
            border-radius: 16px;
            max-width: 600px;
            width: 100%;
            animation: slideDown 0.3s ease;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 24px;
            border-bottom: 2px solid #E5E7EB;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 20px;
            color: #1F2937;
        }

        .modal-header .modal-close {
            font-size: 28px;
            color: #6B7280;
            cursor: pointer;
            transition: color 0.2s;
            line-height: 1;
        }

        .modal-header .modal-close:hover {
            color: #EF4444;
        }

        .modal-request-content form {
            padding: 24px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
            font-size: 14px;
        }

        .required {
            color: #EF4444;
        }

        .form-group input[type="date"],
        .form-group input[type="time"],
        .form-group input[type="file"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px 14px;
            border: 2px solid #E5E7EB;
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.2s;
            box-sizing: border-box;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #10B981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-group small {
            display: block;
            margin-top: 6px;
            color: #6B7280;
            font-size: 12px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 2px solid #E5E7EB;
        }

        .btn-cancel,
        .btn-submit {
            flex: 1;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-cancel {
            background: #F3F4F6;
            color: #6B7280;
        }

        .btn-cancel:hover {
            background: #E5E7EB;
        }

        .btn-submit {
            background: linear-gradient(135deg, #10B981, #059669);
            color: white;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.4);
        }

        @keyframes slideDown {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .modal-request-content {
                margin: 10px;
            }
        }
    </style>
    

    <script>
        // Modal Form Request
        function openRequestForm() {
            document.getElementById('modalRequestForm').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeRequestForm() {
            document.getElementById('modalRequestForm').style.display = 'none';
            document.body.style.overflow = 'auto';
            document.querySelector('#modalRequestForm form').reset();
        }

        // Modal Surat Sakit
        function openSurat(url) {
            document.getElementById('imgSurat').src = url;
            document.getElementById('modalSurat').style.display = 'flex';
        }

        function closeSurat() {
            document.getElementById('modalSurat').style.display = 'none';
            document.getElementById('imgSurat').src = '';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modalRequest = document.getElementById('modalRequestForm');
            const modalSurat = document.getElementById('modalSurat');
            
            if (event.target == modalRequest) {
                closeRequestForm();
            }
            
            if (event.target == modalSurat) {
                closeSurat();
            }
        }
    </script>
</body>
</html>