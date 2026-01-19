<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style_admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    @include('admin.partials.header')
    @include('admin.partials.navigation')

    


    <main class="main-content">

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
                <button type="button" class="calendar-btn"
                        onclick="document.getElementById('filterDate').showPicker()">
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
<div class="filter-gap"></div>
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-times-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @if(session('message'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('message') }}
            </div>
        @endif

      {{-- Card 1 — Pengajuan Cuti Perawat --}}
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
                    <th>Alasan</th>
                    <th>Tanggal Cuti</th>
                    <th>Status Approval</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests_old as $index => $request)
                <tr
    data-nama="{{ strtolower($request->perawat_nama) }}"
    data-nip="{{ strtolower($request->nip ?? '') }}"
    data-tanggal="{{ \Carbon\Carbon::parse($request->schedule_date)->format('Y-m-d') }}"
>

                    <td>{{ $index + 1 }}</td>

                    {{-- NAMA --}}
                    <td>
                        <div class="perawat-info">
                            <div class="perawat-avatar">
                                <img src="{{ asset('asset/profil_perawat3.png') }}" alt="Avatar">
                            </div>
                            <span>{{ $request->perawat_nama }}</span>
                        </div>
                    </td>

                    {{-- NIP --}}
                    <td>{{ $request->nip ?? '-' }}</td>

                    {{-- POSISI --}}
                    <td>
                        {{ ucfirst($request->jenis_perawat ?? 'Perawat Umum') }}
                    </td>

                    {{-- ALASAN --}}
                    <td style="max-width:200px;">
                        {{ $request->request_reason }}

                        @if(!empty($request->proof_file))
                            <br>
                            <a href="{{ asset('asset/surat_dokter/' . $request->proof_file) }}"
                            target="_blank"
                            class="link-surat">
                                <i class="fas fa-file-medical"></i> Lihat Surat Dokter
                            </a>
                        @endif
                    </td>


                    {{-- TANGGAL CUTI --}}
                    <td>
                        {{ \Carbon\Carbon::parse($request->schedule_date)->format('d/m/Y') }}
                    </td>

                    {{-- STATUS APPROVAL --}}
                    <td>
                        <div style="display:flex;flex-direction:column;gap:5px;">
                            {{-- Kepala Perawat --}}
                            @if($request->approved_by_kepala_perawat === 'disetujui')
                                <span class="status-badge status-disetujui" style="font-size:11px;">
                                    <i class="fas fa-check"></i> Kepala Perawat
                                </span>
                            @elseif($request->approved_by_kepala_perawat === 'ditolak')
                                <span class="status-badge status-ditolak" style="font-size:11px;">
                                    <i class="fas fa-times"></i> Kepala Perawat
                                </span>
                            @else
                                <span class="status-badge status-menunggu" style="font-size:11px;">
                                    <i class="fas fa-clock"></i> Kepala Perawat
                                </span>
                            @endif

                            {{-- Direktur --}}
                            @if($request->approved_by_direktur === 'disetujui')
                                <span class="status-badge status-disetujui" style="font-size:11px;">
                                    <i class="fas fa-check"></i> Direktur
                                </span>
                            @elseif($request->approved_by_direktur === 'ditolak')
                                <span class="status-badge status-ditolak" style="font-size:11px;">
                                    <i class="fas fa-times"></i> Direktur
                                </span>
                            @else
                                <span class="status-badge status-menunggu" style="font-size:11px;">
                                    <i class="fas fa-clock"></i> Direktur
                                </span>
                            @endif
                        </div>
                    </td>

                    {{-- AKSI KEPALA PERAWAT --}}
                    <td>
                        @if($request->approved_by_kepala_perawat === 'pending')
                        <div style="display:flex;flex-direction:column;gap:8px;">
                            <form action="{{ route('admin.process.request') }}" method="POST">
                                @csrf
                                <input type="hidden" name="request_id" value="{{ $request->id }}">
                                <button name="action" value="setujui"
                                    class="action-btn setuju btn-full">
                                    <i class="fas fa-check"></i> Setujui
                                </button>
                            </form>

                            <form action="{{ route('admin.process.request') }}" method="POST">
                                @csrf
                                <input type="hidden" name="request_id" value="{{ $request->id }}">
                                <button name="action" value="tolak"
                                    class="action-btn tolak btn-full">
                                    <i class="fas fa-times"></i> Tolak
                                </button>
                            </form>
                        </div>

                        @elseif($request->approved_by_kepala_perawat === 'disetujui')
                        <button class="action-btn approved btn-full" disabled>
                            <i class="fas fa-check-circle"></i> Sudah Disetujui
                        </button>

                        @elseif($request->approved_by_kepala_perawat === 'ditolak')
                        <button class="action-btn ditolak-btn btn-full" disabled>
                            <i class="fas fa-times-circle"></i> Ditolak
                        </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;">
                        Tidak ada pengajuan cuti
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


        {{-- Card 2 — Request Jadwal Baru --}}
        <div class="schedule-section" style="margin-top:40px;">
            <h3>Request Jadwal Baru</h3>

            <div class="requests-list">
                @forelse($requests_new as $request)
                    <div class="request-card"
                            data-nama="{{ strtolower($request->perawat_nama) }}"
                            data-nip="{{ strtolower($request->nip) }}"
                            data-tanggal="{{ \Carbon\Carbon::parse($request->schedule_date)->format('Y-m-d') }}">

                                                <div class="request-header">
                                                    <div class="request-info">
                                                        <div class="perawat-info">
                                                            <div class="perawat-avatar">
                                                                <img src="{{ asset('asset/profil_perawat3.png') }}" alt="Avatar">
                                                            </div>
                                                            <div>
                                                                <div>
                            <span class="perawat-name">{{ $request->perawat_nama }}</span>
                            <span class="perawat-nip">NIP: {{ $request->nip ?? '-' }}</span>

                            <p class="perawat-meta">
                                {{ \Carbon\Carbon::parse($request->schedule_date)->format('d/m/Y') }} |
                                {{ \Carbon\Carbon::parse($request->start_time)->format('H:i') }} -
                                {{ \Carbon\Carbon::parse($request->end_time)->format('H:i') }}

                                @if(isset($request->shift_name))
                                    <span class="shift-badge">
                                        Shift {{ $request->shift_name }}
                                    </span>
                                @endif
                            </p>
                        </div>
                                       
                                    </div>
                                </div>
                            </div>
                            <span class="status-badge status-{{ strtolower(str_replace(' ', '-', $request->request_status)) }}">
                                {{ $request->request_status }}
                            </span>
                        </div>

                        <div class="request-body">
                            {{-- Tampilkan surat dokter jika ada --}}
                            @if(!empty($request->proof_file))
                                <div style="margin-top: 12px;">
                                    <a href="{{ asset('asset/surat_dokter/' . $request->proof_file) }}" 
                                       target="_blank" 
                                       style="display: inline-flex; align-items: center; gap: 6px; color: #0EA5E9; text-decoration: none; font-size: 13px;">
                                        <i class="fas fa-file-medical"></i>
                                        Lihat Surat Dokter
                                    </a>
                                </div>
                            @endif
                        </div>

                        {{-- Tombol Action Approve/Reject Kepala Perawat --}}
                        @if($request->request_status === 'Menunggu Persetujuan Kepala Perawat')
                            <div class="request-actions">
                                <form action="{{ route('admin.approve.schedule.request', $request->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="action-btn setuju">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                        Setujui & Ubah Jadwal
                                    </button>
                                </form>
                                <form action="{{ route('admin.reject.schedule.request', $request->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="action-btn tolak">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <p style="text-align: center; color: #666; padding: 20px;">Tidak ada request jadwal baru</p>
                @endforelse
            </div>
        </div>
    </main>

    <style>
        /* Alert Styles */
        .alert {
            padding: 14px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.3s ease;
        }

        .alert-success {
            background: linear-gradient(135deg, #10B981, #059669);
            color: white;
        }

        .alert-error {
            background: linear-gradient(135deg, #EF4444, #DC2626);
            color: white;
        }

        .alert i {
            font-size: 18px;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-10px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Status Badge Styles */
        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .status-menunggu,
        .status-menunggu-persetujuan-kepala-perawat {
            background: #FEF3C7;
            color: #D97706;
        }

        .status-disetujui {
            background: #D1FAE5;
            color: #059669;
        }

        .status-ditolak {
            background: #FEE2E2;
            color: #DC2626;
        }

        .pengajuan-table {
    width: 100%;
    border-collapse: collapse;
}

.pengajuan-table th,
.pengajuan-table td {
    padding: 14px;
    border-bottom: 1px solid #E5E7EB;
    text-align: left;
    font-size: 14px;
}

.badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 12px;
    margin-right: 6px;
}

.badge-green {
    background: #DCFCE7;
    color: #15803D;
}

.badge-yellow {
    background: #FEF3C7;
    color: #B45309;
}

.btn-approve {
    background: #10B981;
    color: white;
    padding: 6px 12px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
}

.btn-reject {
    background: #EF4444;
    color: white;
    padding: 6px 12px;
    border-radius: 6px;
    border: none;
    margin-left: 6px;
    cursor: pointer;
}

.link-surat {
    font-size: 12px;
    color: #0EA5E9;
    text-decoration: none;
}

.status-wrapper {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
.perawat-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.perawat-avatar img {
    width: 36px;
    height: 36px;
    border-radius: 50%;
}

/* ================= FILTER STICKY (SAMAIN DIREKTUR) ================= */

.filter-section-sticky {
    position: sticky;
    top: 3px; /* tinggi header + nav */
    z-index: 50;
    background: white;
    padding: 15px 0;
    border-radius: 12px;
    margin-top: -10px;
}

.content-spacer {
    height: 25px;
}

.filter-gap {
    height: 25px; /* bisa 24–32px, sesuaikan rasa */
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
    color: #6B7280;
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
}

.reset-btn:hover {
    background: #4B5563;
}

.perawat-name {
    font-weight: 600;
    font-size: 14px;
    color: #111827;
}

.perawat-nip {
    display: block;
    font-size: 12px;
    color: #6B7280;
    margin-top: 2px;
}

.perawat-meta {
    margin: 6px 0 0;
    font-size: 13px;
    color: #6B7280;
}

.shift-badge {
    background: #E0F2FE;
    color: #0369A1;
    padding: 2px 8px;
    border-radius: 999px;
    font-size: 11px;
    margin-left: 6px;
}


    </style>
   <script>
    document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const dateInput   = document.getElementById('filterDate');
    const resetBtn    = document.getElementById('resetBtn');

    const tableRows = document.querySelectorAll('.schedule-table tbody tr');
    const requestCards = document.querySelectorAll('.request-card');

    function applyFilter() {
        const keyword = searchInput.value.toLowerCase();
        const date = dateInput.value;

        /* ================= CARD 1 (TABLE) ================= */
        tableRows.forEach(row => {
    const nama = row.dataset.nama || '';
    const nip  = row.dataset.nip || '';
    const tanggal = row.dataset.tanggal || '';

    const matchSearch = !keyword || nama.includes(keyword) || nip.includes(keyword);
    const matchDate = !date || tanggal === date;

    row.style.display = (matchSearch && matchDate) ? '' : 'none';
});

        /* ================= CARD 2 (REQUEST CARD) ================= */
        requestCards.forEach(card => {
            const nama = card.dataset.nama || '';
            const nip = card.dataset.nip || '';
            const tanggal = card.dataset.tanggal || '';

            const matchSearch = !keyword || nama.includes(keyword) || nip.includes(keyword);
            const matchDate = !date || tanggal === date;

            card.style.display = (matchSearch && matchDate) ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', applyFilter);
    dateInput.addEventListener('change', applyFilter);

    resetBtn.addEventListener('click', () => {
        searchInput.value = '';
        dateInput.value = '';
        document.getElementById('selectedDateText').innerText = 'Pilih Tanggal';

        tableRows.forEach(row => row.style.display = '');
        requestCards.forEach(card => card.style.display = '');
    });

    dateInput.addEventListener('change', () => {
        if (dateInput.value) {
            const d = new Date(dateInput.value);
            document.getElementById('selectedDateText').innerText =
                d.toLocaleDateString('id-ID');
        }
    });

    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(alert => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.3s ease';
            setTimeout(() => alert.remove(), 300);
        });
    }, 3000);
});

</script>


</body>
</html>
