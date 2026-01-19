<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Direktur</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style_admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    @include('direktur.partials.header')
    @include('direktur.partials.navigation')

    <main class="main-content">
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Filter Section (Sticky) -->
        <div class="filter-section-sticky">
            <div class="filter-container">
                <div class="filter-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                    <input type="text" id="searchInput" placeholder="Cari nama atau NIP perawat...">
                </div>
                
                <div class="filter-right">
                    <div class="date-picker-wrapper">
                        <input type="date" id="filterDate" class="hidden-date-input">
                        <button type="button" class="calendar-btn" onclick="document.getElementById('filterDate').showPicker()">
                            <i class="fas fa-calendar-alt"></i>
                        </button>
                        <span id="selectedDateText" class="selected-date-text">Pilih Tanggal</span>
                    </div>
                    <button id="resetBtn" class="reset-btn">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                </div>
            </div>
        </div>

        <!-- 1️⃣ PENGAJUAN CUTI (DI ATAS) -->
        <div class="schedule-section">
            <h3>Pengajuan Cuti Perawat</h3>
            <div class="table-container">
                <table class="schedule-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>NIP</th>
                            <th>Posisi</th>
                            <th>Alasan Cuti</th>
                            <th>Tanggal Cuti</th>
                            <th>Status Approval</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="cutiTableBody">
                        @forelse($cutiRequests as $index => $cuti)
                        <tr class="cuti-row" 
                            data-nama="{{ strtolower($cuti->user->nama_lengkap) }}"
                            data-nip="{{ strtolower($cuti->user->nip ?? '') }}"
                            data-tanggal="{{ $cuti->tanggal_cuti_mulai }}">
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="perawat-info">
                                    <div class="perawat-avatar">
                                        <img src="{{ asset('asset/profile_icon.png') }}" alt="Avatar">
                                    </div>
                                    <span>{{ $cuti->user->nama_lengkap }}</span>
                                </div>
                            </td>
                            <td>{{ $cuti->user->nip ?? '-' }}</td>
                            <td>{{ ucfirst($cuti->user->jenis_perawat ?? '-') }}</td>
                            <td style="max-width: 200px;">{{ $cuti->request_reason }}</td>
                            <td>
                                @if($cuti->tanggal_cuti_mulai && $cuti->tanggal_cuti_selesai)
                                    {{ \Carbon\Carbon::parse($cuti->tanggal_cuti_mulai)->format('d/m/Y') }} - 
                                    {{ \Carbon\Carbon::parse($cuti->tanggal_cuti_selesai)->format('d/m/Y') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; flex-direction: column; gap: 5px;">
                                    @if($cuti->approved_by_kepala_perawat === 'disetujui')
                                        <span class="status-badge status-aktif" style="font-size: 11px;">
                                            <i class="fas fa-check"></i> Kepala Perawat
                                        </span>
                                    @else
                                        <span class="status-badge status-menunggu" style="font-size: 11px;">
                                            <i class="fas fa-clock"></i> Kepala Perawat
                                        </span>
                                    @endif

                                    @if($cuti->approved_by_direktur === 'disetujui')
                                        <span class="status-badge status-aktif" style="font-size: 11px;">
                                            <i class="fas fa-check"></i> Direktur
                                        </span>
                                    @elseif($cuti->approved_by_direktur === 'ditolak')
                                        <span class="status-badge status-ditolak" style="font-size: 11px;">
                                            <i class="fas fa-times"></i> Direktur
                                        </span>
                                    @else
                                        <span class="status-badge status-menunggu" style="font-size: 11px;">
                                            <i class="fas fa-clock"></i> Direktur
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($cuti->approved_by_kepala_perawat === 'disetujui' && $cuti->approved_by_direktur !== 'disetujui' && $cuti->approved_by_direktur !== 'ditolak')
                                    <!-- TOMBOL SETUJUI & TOLAK -->
                                    <div style="display: flex; flex-direction: column; gap: 8px;">
                                        <form action="{{ route('direktur.approve.cuti', $cuti->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="action-btn setuju btn-full">
                                                <i class="fas fa-check"></i> Setujui
                                            </button>
                                        </form>
                                        <form action="{{ route('direktur.reject.cuti', $cuti->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="action-btn tolak btn-full" onclick="return confirm('Yakin ingin menolak pengajuan cuti ini?')">
                                                <i class="fas fa-times"></i> Tolak
                                            </button>
                                        </form>
                                    </div>
                                @elseif($cuti->approved_by_direktur === 'disetujui')
                                    <button type="button" class="action-btn approved btn-full" disabled>
                                        <i class="fas fa-check-circle"></i> Sudah Disetujui
                                    </button>
                                @elseif($cuti->approved_by_direktur === 'ditolak')
                                    <button type="button" class="action-btn ditolak-btn btn-full" disabled>
                                        <i class="fas fa-times-circle"></i> Ditolak
                                    </button>
                                @else
                                    <button type="button" class="action-btn disabled btn-full" disabled>
                                        <i class="fas fa-clock"></i> Menunggu Kepala Perawat
                                    </button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 20px;">Tidak ada pengajuan cuti</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 2️⃣ PENGAJUAN PERUBAHAN JADWAL (DI BAWAH) -->
        <div class="schedule-section" style="margin-top: 40px;">
            <h3>Pengajuan Perubahan Jadwal</h3>
            <div class="requests-list" id="jadwalRequestsList">
                @forelse($scheduleRequests as $request)
                <div class="request-card jadwal-card" 
                     data-nama="{{ strtolower($request->user->nama_lengkap) }}"
                     data-nip="{{ strtolower($request->user->nip ?? '') }}"
                     data-tanggal="{{ $request->schedule->schedule_date->format('Y-m-d') }}">
                    <div class="request-header">
                        <div class="request-info">
                            <div class="perawat-info">
                                <div class="perawat-avatar">
                                    <img src="{{ asset('asset/profile_icon.png') }}" alt="Avatar">
                                </div>
                                <div>
                                    <span style="font-weight: 600;">{{ $request->user->nama_lengkap }}</span>
                                    <span style="font-size: 12px; color: #6B7280; display: block;">NIP: {{ $request->user->nip ?? '-' }}</span>
                                </div>
                            </div>
                            <div class="request-details">
                                <p>{{ $request->schedule->schedule_date->format('d/m/Y') }} | 
                                   {{ \Carbon\Carbon::parse($request->schedule->shift->start_time)->format('H:i') }} - 
                                   {{ \Carbon\Carbon::parse($request->schedule->shift->end_time)->format('H:i') }}</p>
                            </div>
                        </div>
                        <div class="status-info">
                            <span class="status-badge status-{{ strtolower($request->request_status) }}">
                                {{ $request->request_status }}
                            </span>
                        </div>
                    </div>
                    <div class="request-body">
                        <p><strong>Alasan:</strong> {{ $request->request_reason }}</p>
                        
                        <!-- Status Approval -->
                        <div class="approval-status">
                            @if($request->approved_by_kepala_perawat === 'disetujui')
                                <p style="color: #10B981; margin-top: 10px;">
                                    <i class="fas fa-check-circle"></i> Disetujui oleh Kepala Perawat
                                </p>
                            @elseif($request->approved_by_kepala_perawat === 'ditolak')
                                <p style="color: #EF4444; margin-top: 10px;">
                                    <i class="fas fa-times-circle"></i> Ditolak oleh Kepala Perawat
                                </p>
                            @else
                                <p style="color: #F59E0B; margin-top: 10px;">
                                    <i class="fas fa-clock"></i> Menunggu persetujuan Kepala Perawat
                                </p>
                            @endif

                            @if($request->approved_by_direktur === 'disetujui')
                                <p style="color: #10B981; margin-top: 5px;">
                                    <i class="fas fa-check-circle"></i> Disetujui oleh Direktur
                                </p>
                            @elseif($request->approved_by_direktur === 'ditolak')
                                <p style="color: #EF4444; margin-top: 5px;">
                                    <i class="fas fa-times-circle"></i> Ditolak oleh Direktur
                                </p>
                            @endif
                        </div>
                    </div>

                    <!-- Tombol Aksi untuk Direktur -->
                    @if($request->approved_by_kepala_perawat === 'disetujui' && 
                        $request->approved_by_direktur === 'menunggu')
                    <div class="request-actions">
                        <!-- Tombol Setujui -->
                        <button type="button" class="action-btn setuju" onclick="showApproveModal({{ $request->id }}, {{ json_encode($request->user->nama_lengkap) }})">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            Setujui
                        </button>
                        
                        <!-- Tombol Tolak -->
                        <button type="button" class="action-btn tolak" onclick="showRejectModal({{ $request->id }}, {{ json_encode($request->user->nama_lengkap) }})">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                            Tolak
                        </button>
                    </div>
                    @elseif($request->approved_by_direktur === 'disetujui')
                    <div class="status-badge status-disetujui">
                        <i class="fas fa-check-circle"></i> Sudah Disetujui Direktur
                    </div>
                    @elseif($request->approved_by_direktur === 'ditolak')
                    <div class="status-badge status-ditolak">
                        <i class="fas fa-times-circle"></i> Ditolak oleh Direktur
                    </div>
                    @endif
                </div>
                @empty
                <p style="text-align: center; color: #666; padding: 20px;">Tidak ada pengajuan perubahan jadwal</p>
                @endforelse
            </div>
        </div>
    </main>

    <!-- Modal Approve Perubahan Jadwal -->
    <div id="approveJadwalModal" class="modal-overlay" style="display: none;">
        <div class="modal-box">
            <h3>Setujui Pengajuan Perubahan Jadwal</h3>
            <p id="approveJadwalText"></p>
            <form action="{{ route('direktur.process.jadwal') }}" method="POST">
                @csrf
                <input type="hidden" name="request_id" id="approveJadwalId">
                <input type="hidden" name="action" value="setujui">
                <div class="modal-actions">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-check"></i> Ya, Setujui
                    </button>
                    <button type="button" class="btn-cancel" onclick="hideModal('approveJadwalModal')">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Reject Perubahan Jadwal -->
    <div id="rejectJadwalModal" class="modal-overlay" style="display: none;">
        <div class="modal-box">
            <h3>Tolak Pengajuan Perubahan Jadwal</h3>
            <p id="rejectJadwalText"></p>
            <form action="{{ route('direktur.process.jadwal') }}" method="POST">
                @csrf
                <input type="hidden" name="request_id" id="rejectJadwalId">
                <input type="hidden" name="action" value="tolak">
                <div class="modal-input-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Alasan Penolakan (Opsional)</label>
                    <textarea name="keterangan" rows="3" placeholder="Berikan alasan penolakan..." style="width: 100%; padding: 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-family: 'Poppins', sans-serif;"></textarea>
                </div>
                <div class="modal-actions">
                    <button type="submit" class="btn-submit" style="background: #EF4444;">
                        <i class="fas fa-times"></i> Ya, Tolak
                    </button>
                    <button type="button" class="btn-cancel" onclick="hideModal('rejectJadwalModal')">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Show Modal Approve Jadwal
        function showApproveModal(id, nama) {
            document.getElementById('approveJadwalId').value = id;
            document.getElementById('approveJadwalText').textContent = `Apakah Anda yakin ingin menyetujui pengajuan perubahan jadwal dari ${nama}?`;
            document.getElementById('approveJadwalModal').style.display = 'flex';
        }

        // Show Modal Reject Jadwal
        function showRejectModal(id, nama) {
            document.getElementById('rejectJadwalId').value = id;
            document.getElementById('rejectJadwalText').textContent = `Apakah Anda yakin ingin menolak pengajuan perubahan jadwal dari ${nama}?`;
            document.getElementById('rejectJadwalModal').style.display = 'flex';
        }

        // Hide Modal
        function hideModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Auto hide alert
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(el => el.style.display = 'none');
        }, 3000);

        // ======================================
        // FILTER FUNCTIONALITY
        // ======================================
        const searchInput = document.getElementById('searchInput');
        const filterDate = document.getElementById('filterDate');
        const resetBtn = document.getElementById('resetBtn');

        // Filter function
        function applyFilters() {
            const searchValue = searchInput.value.toLowerCase();
            const dateValue = filterDate.value;

            // Filter Cuti Table
            const cutiRows = document.querySelectorAll('.cuti-row');
            let visibleCutiCount = 0;
            
            cutiRows.forEach((row, index) => {
                const nama = row.getAttribute('data-nama');
                const nip = row.getAttribute('data-nip');
                const tanggal = row.getAttribute('data-tanggal');
                
                const matchSearch = !searchValue || nama.includes(searchValue) || nip.includes(searchValue);
                const matchDate = !dateValue || tanggal === dateValue;
                
                if (matchSearch && matchDate) {
                    row.style.display = '';
                    visibleCutiCount++;
                    row.querySelector('td:first-child').textContent = visibleCutiCount;
                } else {
                    row.style.display = 'none';
                }
            });

            // Filter Jadwal Cards
            const jadwalCards = document.querySelectorAll('.jadwal-card');
            jadwalCards.forEach(card => {
                const nama = card.getAttribute('data-nama');
                const nip = card.getAttribute('data-nip');
                const tanggal = card.getAttribute('data-tanggal');
                
                const matchSearch = !searchValue || nama.includes(searchValue) || nip.includes(searchValue);
                const matchDate = !dateValue || tanggal === dateValue;
                
                if (matchSearch && matchDate) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Event listeners
        searchInput.addEventListener('input', applyFilters);
        filterDate.addEventListener('change', function() {
            const dateValue = this.value;
            const dateText = document.getElementById('selectedDateText');
            
            if (dateValue) {
                const [year, month, day] = dateValue.split('-');
                dateText.textContent = `${day}/${month}/${year}`;
                dateText.style.color = '#111827';
            } else {
                dateText.textContent = 'Pilih Tanggal';
                dateText.style.color = '#9CA3AF';
            }
            
            applyFilters();
        });
        
        // Reset button
        resetBtn.addEventListener('click', () => {
            searchInput.value = '';
            filterDate.value = '';
            document.getElementById('selectedDateText').textContent = 'Pilih Tanggal';
            document.getElementById('selectedDateText').style.color = '#9CA3AF';
            applyFilters();
        });
    </script>

    <style>
        /* Filter Section Sticky */
        .filter-section-sticky {
            position: sticky;
            top: 0;
            background: white;
            z-index: 100;
            padding: 15px 0;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-radius: 12px;
        }

        .filter-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 0 25px;
        }

        .filter-left {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 10px;
            background: #F3F4F6;
            padding: 10px 15px;
            border-radius: 8px;
        }

        .filter-left svg {
            width: 20px;
            height: 20px;
            color: #6B7280;
        }

        .filter-left input {
            flex: 1;
            border: none;
            background: transparent;
            outline: none;
            font-size: 14px;
            color: #111827;
        }

        .filter-left input::placeholder {
            color: #9CA3AF;
        }

        .filter-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .date-picker-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
            background: #F3F4F6;
            padding: 10px 15px;
            border-radius: 8px;
        }

        .hidden-date-input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
            pointer-events: none;
        }

        .calendar-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6B7280;
            transition: color 0.3s;
        }

        .calendar-btn:hover {
            color: #111827;
        }

        .calendar-btn i {
            font-size: 18px;
        }

        .selected-date-text {
            font-size: 14px;
            color: #9CA3AF;
            font-weight: 500;
            min-width: 100px;
        }

        .reset-btn {
            padding: 10px 20px;
            background: #6B7280;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .reset-btn:hover {
            background: #4B5563;
            transform: translateY(-2px);
        }

        /* Rest of the styles */
        .requests-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .request-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .request-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .request-info {
            flex: 1;
        }

        .status-info {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
        }

        .request-details {
            margin-top: 8px;
            color: #6B7280;
            font-size: 14px;
        }

        .request-body {
            padding: 15px;
            background: #F9FAFB;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .request-body p {
            margin: 0;
            color: #374151;
            line-height: 1.6;
        }

        .approval-status {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #E5E7EB;
        }

        .approval-status p {
            margin: 0;
            font-size: 13px;
        }

        .request-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .action-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .action-btn svg {
            width: 18px;
            height: 18px;
        }

        .action-btn.setuju {
            background: #10B981;
            color: white;
        }

        .action-btn.setuju:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        .action-btn.tolak {
            background: #EF4444;
            color: white;
        }

        .action-btn.tolak:hover {
            background: #DC2626;
            transform: translateY(-2px);
        }

        .action-btn.approved {
            background: #10B981;
            color: white;
        }

        .action-btn.ditolak-btn {
            background: #EF4444;
            color: white;
        }

        .action-btn.disabled {
            background: #E5E7EB;
            color: #9CA3AF;
            cursor: not-allowed;
        }

        .btn-full {
            width: 100%;
            justify-content: center;
        }

        .status-badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .status-menunggu {
            background: #FEF3C7;
            color: #92400E;
        }

        .status-disetujui {
            background: #D1FAE5;
            color: #065F46;
        }

        .status-ditolak {
            background: #FEE2E2;
            color: #991B1B;
        }

        .status-aktif {
            background: #D1FAE5;
            color: #065F46;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            background: #D1FAE5;
            color: #065F46;
        }

        /* Modal Overlay */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        /* Modal Box */
        .modal-box {
            background: white;
            padding: 30px;
            border-radius: 16px;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .modal-box h3 {
            margin: 0 0 15px 0;
            font-size: 20px;
            color: #111827;
        }

        .modal-box p {
            margin: 0 0 20px 0;
            color: #6B7280;
            line-height: 1.6;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .btn-submit {
            background: #10B981;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-submit:hover {
            background: #059669;
        }

        .btn-cancel {
            background: #6B7280;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
        }

        .btn-cancel:hover {
            background: #4B5563;
        }
    </style>
</body>
</html>