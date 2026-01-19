<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style_admin.css') }}">
</head>
<body>
    @include('admin.partials.header')
    @include('admin.partials.navigation')

    <main class="main-content">

        <!-- FILTER -->
        <div class="filter-section">
            <div class="filter-left">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polygon points="4 4 20 4 12 13 12 20 8 18 8 13 4 4"/>
                </svg>
                <span>Tampilkan :</span>
            </div>

            <h3 class="schedule-title-filter">
                @if($startDate && $endDate)
                    Jadwal {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
                    - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
                @else
                    {{ $headerTitle }}
                @endif
            </h3>

            <div class="filter-right">
                <input type="date" id="startDate" value="{{ $startDate ?? '' }}">
                <span style="margin: 0 6px;">s/d</span>
                <input type="date" id="endDate" value="{{ $endDate ?? '' }}">

                @if($startDate && $endDate)
                    <a href="{{ route('admin.dashboard') }}" class="reset-filter-btn">
                        Reset
                    </a>
                @endif
            </div>
        </div>

        <!-- TABLE -->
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
                    <tbody>
                        @forelse($schedules as $schedule)
                        <tr>
                            <td>
                                <div class="perawat-info">
                                    <div class="perawat-avatar">
                                        <img src="{{ asset('asset/profil_perawat3.png') }}" alt="Avatar">
                                    </div>
                                    <span>{{ $schedule->user->nama_lengkap }}</span>
                                </div>
                            </td>

                            <td>{{ \Carbon\Carbon::parse($schedule->schedule_date)->format('d/m/Y') }}</td>

                            <td>
                                @php
                                    $name = strtolower($schedule->shift->shift_name);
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
                                    {{ $schedule->shift->shift_name }}
                                </span>
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($schedule->shift->start_time)->format('H:i') }}
                                -
                                {{ \Carbon\Carbon::parse($schedule->shift->end_time)->format('H:i') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 20px;">
                                Tidak ada jadwal yang ditemukan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- SCRIPT FILTER -->
    <script>
        const startDate = document.getElementById('startDate');
        const endDate   = document.getElementById('endDate');

        function applyFilter() {
            if (startDate.value && endDate.value) {
                window.location.href =
                    `{{ route('admin.dashboard') }}?start_date=${startDate.value}&end_date=${endDate.value}`;
            }
        }

        startDate.addEventListener('change', applyFilter);
        endDate.addEventListener('change', applyFilter);
    </script>

</body>
</html>
