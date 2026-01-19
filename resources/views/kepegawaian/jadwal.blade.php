<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Perawat</title>

    <!-- CSS TETAP -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style_admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

@include('kepegawaian.partials.header')
@include('kepegawaian.partials.navigation')

<main class="main-content">

    <!-- FILTER SECTION (SUDAH DIGANTI RANGE) -->
    <div class="filter-section">
        <div class="filter-left">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polygon points="4 4 20 4 12 13 12 20 8 18 8 13 4 4"/>
            </svg>
            <span>Tampilkan Jadwal :</span>
        </div>

        <form method="GET" action="{{ route('kepegawaian.jadwal') }}" class="filter-right">
            <input
                type="date"
                name="start_date"
                value="{{ $startDate ?? '' }}"
            >

            <span style="color:#6B7280;">–</span>

            <input
                type="date"
                name="end_date"
                value="{{ $endDate ?? '' }}"
            >

            <button type="submit" class="reset-filter-btn">
                Filter
            </button>

            @if($startDate && $endDate)
                <a href="{{ route('kepegawaian.jadwal') }}" class="reset-filter-btn">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- TABEL JADWAL -->
    <div class="schedule-section">
        <h3>Jadwal Semua Perawat</h3>

        <div class="table-container">
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Perawat</th>
                        <th>NIP</th>
                        <th>Posisi</th>
                        <th>Tanggal</th>
                        <th>Shift</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>

                @forelse($schedules as $index => $schedule)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            <div class="perawat-info">
                                <div class="perawat-avatar">
                                    <img src="{{ asset('asset/profil_perawat3.png') }}">
                                </div>
                                <span>{{ $schedule->nama_lengkap }}</span>
                            </div>
                        </td>

                        <td>{{ $schedule->nip ?? '-' }}</td>

                        <td>
                            @if($schedule->jenis_perawat)
                                <span class="shift-badge">
                                    {{ ucfirst($schedule->jenis_perawat) }}
                                </span>
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($schedule->schedule_date)->format('d/m/Y') }}
                        </td>

                        <td>
                            @php
                                $name = strtolower($schedule->shift_name);
                                $class = 'shift-default';

                                if (str_contains($name, 'pagi')) {
                                    $class = 'shift-pagi';
                                } elseif (str_contains($name, 'siang')) {
                                    $class = 'shift-siang';
                                } elseif (str_contains($name, 'malam') || str_contains($name, 'ibs')) {
                                    $class = 'shift-malam';
                                } elseif (str_contains($name, 'libur')) {
                                    $class = 'shift-libur';
                                }
                            @endphp

                            <span class="shift-badge {{ $class }}">
                                {{ $schedule->shift_name }}
                            </span>
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}
                            -
                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:20px;">
                            @if($startDate && $endDate)
                                Tidak ada jadwal dari
                                {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
                                sampai
                                {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
                            @else
                                Tidak ada jadwal yang ditemukan
                            @endif
                        </td>
                    </tr>
                @endforelse

                </tbody>
            </table>
        </div>
    </div>

</main>

    <style>
        .reset-filter-btn {
            padding: 8px 16px;
            background: #6B7280;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            display: inline-block;
        }
        .reset-filter-btn:hover {
            background: #4B5563;
        }
        .filter-section {
            background: #FFFFFF;
            padding: 15px 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .filter-left {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #6B7280;
            font-size: 14px;
        }
        .filter-left svg {
            width: 20px;
            height: 20px;
        }
        .filter-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .filter-right input[type="date"] {
            padding: 8px 12px;
            border: 1px solid #D1D5DB;
            border-radius: 6px;
            font-size: 14px;
        }
/* SHIFT BADGE STYLES */
.shift-badge {
    padding: 6px 14px;
    border-radius: 14px;
    font-size: 12px;
    font-weight: 500;
    display: inline-block;
    white-space: nowrap;
}

/* Pagi */
.shift-pagi {
    background: #DCFCE7;
    color: #166534;
}

/* Siang */
.shift-siang {
    background: #FFF4CC;
    color: #6B5E2E;
}

/* Malam / IBS */
.shift-malam {
    background: #EDE9FE;
    color: #5B21B6;
}

/* Libur / Cuti */
.shift-libur {
    background: #F3F4F6;
    color: #374151;
}

/* Default (jaga-jaga) */
.shift-default {
    background: #E5E7EB;
    color: #111827;
}

        /* TABLE IMPROVEMENTS */
        .schedule-table {
            width: 100%;
            border-collapse: collapse;
        }
        .schedule-table th {
            background: #F9FAFB;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #374151;
            border-bottom: 2px solid #E5E7EB;
        }
        .schedule-table td {
            padding: 14px 12px;
            border-bottom: 1px solid #E5E7EB;
        }
        .schedule-table tbody tr:hover {
            background: #F9FAFB;
        }

        .perawat-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .perawat-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            overflow: hidden;
            background: #E5E7EB;
        }
        .perawat-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>
</body>
</html>
