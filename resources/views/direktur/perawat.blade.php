<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Perawat</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style_admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    @include('direktur.partials.header')
    @include('direktur.partials.navigation')

    <main class="main-content">
        <!-- Statistik Perawat -->
        <div class="stats-section">
            <div class="stat-card stat-aktif">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <h4>Perawat Aktif</h4>
                    <p class="stat-number">{{ $perawatAktif }}</p>
                </div>
            </div>

            <div class="stat-card stat-tidak-aktif">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <line x1="23" y1="7" x2="17" y2="13"/>
                        <line x1="17" y1="7" x2="23" y2="13"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <h4>Perawat Tidak Aktif</h4>
                    <p class="stat-number">{{ $perawatTidakAktif }}</p>
                </div>
            </div>

            <div class="stat-card stat-total">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <h4>Total Perawat</h4>
                    <p class="stat-number">{{ $totalPerawat }}</p>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-left">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polygon points="4 4 20 4 12 13 12 20 8 18 8 13 4 4"/>
                </svg>
                <span>Filter Tanggal Masuk:</span>
            </div>
            <div class="filter-right">
                <input type="date" id="filterTanggalMasuk">
                <button id="resetFilterBtn" style="margin-left: 10px;">Reset</button>
            </div>
        </div>

        <div class="schedule-section">
            <h3>Data Perawat</h3>
            
            <div class="table-container">
                <table class="schedule-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>NIP</th>
                            <th>Jenis Kelamin</th>
                            <th>Posisi</th>
                            <th>Tanggal Masuk</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        @forelse($perawat as $index => $p)
                        <tr data-tanggal-masuk="{{ $p->tanggal_masuk }}">
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="perawat-info">
                                    <div class="perawat-avatar">
                                        <img src="{{ asset('asset/profil_perawat3.png') }}" alt="Avatar">
                                    </div>
                                    <span>{{ $p->nama_lengkap }}</span>
                                </div>
                            </td>
                            <td>{{ $p->nip ?? '-' }}</td>
                            <td>{{ $p->jenis_kelamin ?? '-' }}</td>
                            <td>
                                @if($p->jenis_perawat)
                                    <span class="shift-badge">{{ ucfirst($p->jenis_perawat) }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $p->tanggal_masuk ? \Carbon\Carbon::parse($p->tanggal_masuk)->format('d/m/Y') : '-' }}</td>
                            <td>
                                <span class="status-badge status-{{ $p->status_aktif }}">
                                    {{ ucfirst($p->status_aktif) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 20px;">Tidak ada data perawat</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        // Filter Tanggal Masuk
        const filterTanggalMasuk = document.getElementById('filterTanggalMasuk');
        const resetFilterBtn = document.getElementById('resetFilterBtn');
        const tableBody = document.getElementById('tableBody');

        filterTanggalMasuk.addEventListener('change', function() {
            const selectedDate = this.value;
            filterTable(selectedDate);
        });

        resetFilterBtn.addEventListener('click', function() {
            filterTanggalMasuk.value = '';
            filterTable('');
        });

        function filterTable(dateFilter) {
            const rows = tableBody.querySelectorAll('tr');
            let visibleCount = 0;

            rows.forEach((row, index) => {
                const tanggalMasuk = row.getAttribute('data-tanggal-masuk');
                
                if (dateFilter === '' || tanggalMasuk === dateFilter) {
                    row.style.display = '';
                    visibleCount++;
                    row.querySelector('td:first-child').textContent = visibleCount;
                } else {
                    row.style.display = 'none';
                }
            });

            if (visibleCount === 0) {
                const noDataRow = tableBody.querySelector('.no-data-row');
                if (!noDataRow) {
                    const emptyRow = document.createElement('tr');
                    emptyRow.className = 'no-data-row';
                    emptyRow.innerHTML = '<td colspan="7" style="text-align: center; padding: 20px;">Tidak ada data perawat yang sesuai filter</td>';
                    tableBody.appendChild(emptyRow);
                }
            } else {
                const noDataRow = tableBody.querySelector('.no-data-row');
                if (noDataRow) noDataRow.remove();
            }
        }
    </script>

    <style>
        .stats-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon svg {
            width: 30px;
            height: 30px;
        }

        .stat-aktif .stat-icon {
            background: #D1FAE5;
            color: #065F46;
        }

        .stat-tidak-aktif .stat-icon {
            background: #FEE2E2;
            color: #991B1B;
        }

        .stat-total .stat-icon {
            background: #DBEAFE;
            color: #1E40AF;
        }

        .stat-info h4 {
            font-size: 14px;
            color: #6B7280;
            margin: 0 0 8px 0;
            font-weight: 500;
        }

        .stat-number {
            font-size: 32px;
            font-weight: 700;
            margin: 0;
            color: #111827;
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
        .filter-right input[type="date"] {
            padding: 8px 12px;
            border: 1px solid #D1D5DB;
            border-radius: 6px;
            font-size: 14px;
        }
        .filter-right button {
            padding: 8px 16px;
            background: #6B7280;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }
        .filter-right button:hover {
            background: #4B5563;
        }

        .status-badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
        }
        .status-aktif {
            background: #D1FAE5;
            color: #065F46;
        }
        .status-tidak {
            background: #FEE2E2;
            color: #991B1B;
        }
    </style>
</body>
</html>