<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Direktur</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style_admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    @include('direktur.partials.header')
    @include('direktur.partials.navigation')

    <main class="main-content">
        <!-- Filter Section (Sticky) -->
        <div class="filter-section-sticky">
            <div class="filter-container">
                <div class="filter-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                    <input type="text" id="searchInput" placeholder="Cari nama perawat...">
                </div>
                
                <h3 class="schedule-title-filter">{{ $headerTitle }}</h3>
                
                <div class="filter-right">
                    <div class="date-picker-wrapper">
                        <input type="date" id="filterDate" class="hidden-date-input" value="{{ $selectedDate ?? '' }}">
                        <button type="button" class="calendar-btn" onclick="document.getElementById('filterDate').showPicker()">
                            <i class="fas fa-calendar-alt"></i>
                        </button>
                        <span id="selectedDateText" class="selected-date-text">
                            @if($selectedDate)
                                {{ \Carbon\Carbon::parse($selectedDate)->format('d/m/Y') }}
                            @else
                                Pilih Tanggal
                            @endif
                        </span>
                    </div>
                    <button id="resetBtn" class="reset-btn">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                </div>
            </div>
        </div>

        <!-- Jadwal Section -->
        <div class="schedule-section">
            <div class="table-container">
                <table class="schedule-table">
                    <thead>
                        <tr>
                            <th>Perawat</th>
                            <th>Tanggal</th>
                            <th>Shift</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody id="scheduleTableBody">
                        @forelse($schedules as $schedule)
                        <tr class="schedule-row" data-nama="{{ strtolower($schedule->user->nama_lengkap) }}">
                            <td>
                                <div class="perawat-info">
                                    <div class="perawat-avatar">
                                        <img src="{{ asset('asset/profil_perawat3.png') }}" alt="Avatar">
                                    </div>
                                    <span>{{ $schedule->user->nama_lengkap }}</span>
                                </div>
                            </td>
                            <td>{{ $schedule->schedule_date->format('d/m/Y') }}</td> 
                            <td>
                               @php
                                $shiftClasses = [
                                    'pagi' => 'shift-pagi',
                                    'siang' => 'shift-siang',
                                    'malam' => 'shift-malam',
                                    'ibs' => 'shift-malam',
                                    'libur' => 'shift-libur',
                                    'cuti' => 'shift-libur'
                                ];

                                $shiftName = strtolower(trim($schedule->shift->shift_name));
                                $shiftClass = 'shift-default';

                                foreach ($shiftClasses as $key => $class) {
                                    if (str_contains($shiftName, $key)) {
                                        $shiftClass = $class;
                                        break;
                                    }
                                }
                                @endphp

                                <span class="shift-badge {{ $shiftClass }}">{{ $schedule->shift->shift_name }}</span>

                            </td>
                            <td>
                                <div class="waktu-info">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm4.2 14.2L11 13V7h1.5v5.2l4.5 2.7-.8 1.3z"/>
                                    </svg>
                                    {{ \Carbon\Carbon::parse($schedule->shift->start_time)->format('H:i') }} - 
                                    {{ \Carbon\Carbon::parse($schedule->shift->end_time)->format('H:i') }}
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 20px;">Tidak ada jadwal yang ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        const searchInput = document.getElementById('searchInput');
        const filterDate = document.getElementById('filterDate');
        const resetBtn = document.getElementById('resetBtn');
        const selectedDateText = document.getElementById('selectedDateText');

        // Fungsi filter
        function applySearch() {
            const searchValue = searchInput.value.toLowerCase();
            const rows = document.querySelectorAll('.schedule-row');
            
            rows.forEach(row => {
                const nama = row.getAttribute('data-nama');
                if (nama.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        // Event listener untuk search
        searchInput.addEventListener('input', applySearch);

        // Event listener untuk date picker
        filterDate.addEventListener('change', function() {
            const selectedDate = this.value;
            
            if (selectedDate) {
                // Format dan tampilkan tanggal
                const [year, month, day] = selectedDate.split('-');
                selectedDateText.textContent = `${day}/${month}/${year}`;
                selectedDateText.style.color = '#111827';
                
                // Redirect dengan parameter tanggal
                window.location.href = `{{ route('direktur.dashboard') }}?date=${selectedDate}`;
            } else {
                selectedDateText.textContent = 'Pilih Tanggal';
                selectedDateText.style.color = '#9CA3AF';
                window.location.href = `{{ route('direktur.dashboard') }}`;
            }
        });

        // Reset button
        resetBtn.addEventListener('click', function() {
            searchInput.value = '';
            filterDate.value = '';
            selectedDateText.textContent = 'Pilih Tanggal';
            selectedDateText.style.color = '#9CA3AF';
            window.location.href = `{{ route('direktur.dashboard') }}`;
        });

        // Set warna text saat load jika ada tanggal terpilih
        @if($selectedDate)
            selectedDateText.style.color = '#111827';
        @else
            selectedDateText.style.color = '#9CA3AF';
        @endif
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
            max-width: 350px;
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
            flex-shrink: 0;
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

        .schedule-title-filter {
            font-size: 18px;
            font-weight: 600;
            color: #111827;
            margin: 0;
            text-align: center;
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

        /* Shift Badge dengan Warna */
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
    </style>
</body>
</html>