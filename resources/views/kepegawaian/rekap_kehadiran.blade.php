<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Kehadiran Perawat</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style_admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    @include('kepegawaian.partials.header')
    @include('kepegawaian.partials.navigation')

    <main class="main-content">
        <div class="page-header">
            <h2><i class="fas fa-chart-bar"></i> Rekap Kehadiran Perawat</h2>
            <p style="color: #6B7280; margin-top: 8px;">Statistik kehadiran dan cuti perawat per bulan</p>
        </div>

        <!-- Filter Section -->
        <div class="filter-card">
            <div class="filter-group">
                <label for="filterBulan"><i class="fas fa-calendar-alt"></i> Bulan</label>
                <select id="filterBulan" onchange="loadData()">
                    <option value="01">Januari</option>
                    <option value="02">Februari</option>
                    <option value="03">Maret</option>
                    <option value="04">April</option>
                    <option value="05">Mei</option>
                    <option value="06">Juni</option>
                    <option value="07">Juli</option>
                    <option value="08">Agustus</option>
                    <option value="09">September</option>
                    <option value="10">Oktober</option>
                    <option value="11">November</option>
                    <option value="12">Desember</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="filterTahun"><i class="fas fa-calendar"></i> Tahun</label>
                <select id="filterTahun" onchange="loadData()">
                    <option value="2024">2024</option>
                    <option value="2025" selected>2025</option>
                    <option value="2026">2026</option>
                </select>
            </div>
            <button class="btn-filter" onclick="loadData()">
                <i class="fas fa-sync-alt"></i> Refresh Data
            </button>
        </div>

        <!-- Summary Cards -->
        <div class="summary-cards">
            <div class="summary-card green">
                <div class="card-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="card-content">
                    <h3 id="totalMasuk">0</h3>
                    <p>Total Masuk</p>
                </div>
            </div>
            <div class="summary-card orange">
                <div class="card-icon">
                    <i class="fas fa-calendar-times"></i>
                </div>
                <div class="card-content">
                    <h3 id="totalCuti">0</h3>
                    <p>Total Cuti/Izin</p>
                </div>
            </div>
            <div class="summary-card blue">
                <div class="card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="card-content">
                    <h3>{{ $perawat->count() }}</h3>
                    <p>Total Perawat</p>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="charts-container">
            <!-- Diagram Batang -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3><i class="fas fa-chart-bar"></i> Rekap Per Perawat</h3>
                    <span class="chart-subtitle">Jumlah hari masuk vs cuti</span>
                </div>
                <div class="chart-wrapper">
                    <canvas id="barChart"></canvas>
                </div>
            </div>

            <!-- Diagram Pie -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3><i class="fas fa-chart-pie"></i> Persentase Kehadiran</h3>
                    <span class="chart-subtitle">Total keseluruhan</span>
                </div>
                <div class="chart-wrapper">
                    <canvas id="pieChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Tabel Detail -->
        <div class="table-card">
            <div class="table-header">
                <h3><i class="fas fa-table"></i> Detail Kehadiran</h3>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Perawat</th>
                            <th>Jumlah Masuk</th>
                            <th>Jumlah Cuti/Izin</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 40px;">
                                <i class="fas fa-spinner fa-spin" style="font-size: 24px; color: #10B981;"></i>
                                <p style="margin-top: 10px; color: #6B7280;">Memuat data...</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <style>
        .page-header {
            margin-bottom: 30px;
        }

        .page-header h2 {
            font-size: 28px;
            color: #1F2937;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .filter-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            display: flex;
            gap: 20px;
            align-items: flex-end;
            margin-bottom: 30px;
        }

        .filter-group {
            flex: 1;
        }

        .filter-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
            font-size: 14px;
        }

        .filter-group label i {
            margin-right: 6px;
            color: #10B981;
        }

        .filter-group select {
            width: 100%;
            padding: 10px 14px;
            border: 2px solid #E5E7EB;
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.2s;
        }

        .filter-group select:focus {
            outline: none;
            border-color: #10B981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        .btn-filter {
            padding: 10px 24px;
            background: linear-gradient(135deg, #10B981, #059669);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.4);
        }

        .summary-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            display: flex;
            gap: 20px;
            align-items: center;
            transition: all 0.3s;
        }

        .summary-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .card-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .summary-card.green .card-icon {
            background: #D1FAE5;
            color: #059669;
        }

        .summary-card.orange .card-icon {
            background: #FEF3C7;
            color: #D97706;
        }

        .summary-card.blue .card-icon {
            background: #DBEAFE;
            color: #2563EB;
        }

        .card-content h3 {
            font-size: 32px;
            font-weight: 700;
            margin: 0 0 4px 0;
        }

        .summary-card.green .card-content h3 { color: #059669; }
        .summary-card.orange .card-content h3 { color: #D97706; }
        .summary-card.blue .card-content h3 { color: #2563EB; }

        .card-content p {
            margin: 0;
            color: #6B7280;
            font-size: 14px;
        }

        .charts-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .chart-card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .chart-header {
            margin-bottom: 20px;
        }

        .chart-header h3 {
            font-size: 18px;
            color: #1F2937;
            margin: 0 0 4px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .chart-subtitle {
            color: #6B7280;
            font-size: 13px;
        }

        .chart-wrapper {
            position: relative;
            height: 300px;
        }

        .table-card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .table-header {
            margin-bottom: 20px;
        }

        .table-header h3 {
            font-size: 18px;
            color: #1F2937;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #F9FAFB;
        }

        th {
            padding: 12px 16px;
            text-align: left;
            font-weight: 600;
            color: #374151;
            font-size: 13px;
            border-bottom: 2px solid #E5E7EB;
        }

        td {
            padding: 12px 16px;
            border-bottom: 1px solid #F3F4F6;
            color: #1F2937;
            font-size: 14px;
        }

        tbody tr:hover {
            background: #F9FAFB;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-badge.aktif {
            background: #D1FAE5;
            color: #059669;
        }

        .status-badge.sering-cuti {
            background: #FEE2E2;
            color: #DC2626;
        }

        @media (max-width: 1024px) {
            .charts-container {
                grid-template-columns: 1fr;
            }

            .summary-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <script>
        let barChart, pieChart;

        // Set bulan dan tahun saat ini
        document.addEventListener('DOMContentLoaded', function() {
            const bulanSekarang = String(new Date().getMonth() + 1).padStart(2, '0');
            document.getElementById('filterBulan').value = bulanSekarang;
            loadData();
        });

        function loadData() {
            const bulan = document.getElementById('filterBulan').value;
            const tahun = document.getElementById('filterTahun').value;

            // Fetch data dari API
            fetch(`{{ route('kepegawaian.rekap.data') }}?bulan=${bulan}&tahun=${tahun}`)
                .then(response => response.json())
                .then(data => {
                    updateSummary(data);
                    updateCharts(data);
                    updateTable(data);
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Gagal memuat data!');
                });
        }

        function updateSummary(data) {
            document.getElementById('totalMasuk').textContent = data.total_masuk;
            document.getElementById('totalCuti').textContent = data.total_cuti;
        }

        function updateCharts(data) {
            const labels = data.perawat.map(p => p.nama);
            const dataMasuk = data.perawat.map(p => p.masuk);
            const dataCuti = data.perawat.map(p => p.cuti);

            // Destroy old charts
            if (barChart) barChart.destroy();
            if (pieChart) pieChart.destroy();

            // Bar Chart
            const ctxBar = document.getElementById('barChart').getContext('2d');
            barChart = new Chart(ctxBar, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Masuk',
                            data: dataMasuk,
                            backgroundColor: '#10B981',
                            borderRadius: 8
                        },
                        {
                            label: 'Cuti/Izin',
                            data: dataCuti,
                            backgroundColor: '#F59E0B',
                            borderRadius: 8
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });

            // Pie Chart
            const ctxPie = document.getElementById('pieChart').getContext('2d');
            pieChart = new Chart(ctxPie, {
                type: 'pie',
                data: {
                    labels: ['Masuk', 'Cuti/Izin'],
                    datasets: [{
                        data: [data.total_masuk, data.total_cuti],
                        backgroundColor: ['#10B981', '#F59E0B'],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        }
                    }
                }
            });
        }

        function updateTable(data) {
            const tbody = document.getElementById('tableBody');
            tbody.innerHTML = '';

            if (data.perawat.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: #6B7280;">
                            <i class="fas fa-inbox" style="font-size: 48px; opacity: 0.3;"></i>
                            <p style="margin-top: 10px;">Tidak ada data untuk bulan ini</p>
                        </td>
                    </tr>
                `;
                return;
            }

            data.perawat.forEach((p, index) => {
                const status = p.cuti > p.masuk ? 
                    '<span class="status-badge sering-cuti">Sering Cuti</span>' : 
                    '<span class="status-badge aktif">Aktif</span>';

                tbody.innerHTML += `
                    <tr>
                        <td>${index + 1}</td>
                        <td><strong>${p.nama}</strong></td>
                        <td><span style="color: #10B981; font-weight: 600;">${p.masuk} hari</span></td>
                        <td><span style="color: #F59E0B; font-weight: 600;">${p.cuti} hari</span></td>
                        <td>${status}</td>
                    </tr>
                `;
            });
        }
    </script>
</body>
</html>