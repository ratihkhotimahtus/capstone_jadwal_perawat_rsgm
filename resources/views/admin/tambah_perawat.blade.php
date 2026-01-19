<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kepegawaian</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style_admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
   @include('admin.partials.header')
@include('admin.partials.navigation')


    <main class="main-content">
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- BOX STATISTIK -->
        <div class="stats-container">
            <div class="stat-box">
                <div class="stat-icon" style="background: #3B82F6;">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $totalPerawat }}</h3>
                    <p>Total Perawat</p>
                </div>
            </div>

            <div class="stat-box">
                <div class="stat-icon" style="background: #10B981;">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $perawatAktif }}</h3>
                    <p>Perawat Aktif</p>
                </div>
            </div>

            <div class="stat-box">
                <div class="stat-icon" style="background: #EF4444;">
                    <i class="fas fa-user-times"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $perawatTidakAktif }}</h3>
                    <p>Perawat Tidak Aktif</p>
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
            <div class="perawat-header">
                <h3>Data Perawat</h3>
                
            </div>
            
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
                            <th>Aksi</th>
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
                            <td>
                                <div style="display: flex; gap: 8px; align-items: center;">
                                    
                                    
                                    <a href="{{ route('admin.perawat.detail', $p->id) }}" class="action-btn detail-btn" title="Detail & Dokumen">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 20px;">Tidak ada data perawat</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>



    <script>
        

        const filterTanggalMasuk = document.getElementById('filterTanggalMasuk');
        const resetFilterBtn = document.getElementById('resetFilterBtn');
        const tableBody = document.getElementById('tableBody');

        filterTanggalMasuk.addEventListener('change', function() {
            filterTable(this.value);
        });

        resetFilterBtn.addEventListener('click', function() {
            filterTanggalMasuk.value = '';
            filterTable('');
        });

        function filterTable(dateFilter) {
            const rows = tableBody.querySelectorAll('tr:not(.no-data-row)');
            let visibleCount = 0;

            rows.forEach((row) => {
                const tanggalMasuk = row.getAttribute('data-tanggal-masuk');
                
                if (dateFilter === '' || tanggalMasuk === dateFilter) {
                    row.style.display = '';
                    visibleCount++;
                    const firstTd = row.querySelector('td:first-child');
                    if(firstTd) firstTd.textContent = visibleCount;
                } else {
                    row.style.display = 'none';
                }
            });

            const noDataRow = tableBody.querySelector('.no-data-row');
            if (visibleCount === 0) {
                if (!noDataRow) {
                    const emptyRow = document.createElement('tr');
                    emptyRow.className = 'no-data-row';
                    emptyRow.innerHTML = '<td colspan="8" style="text-align: center; padding: 20px;">Tidak ada data perawat yang sesuai filter</td>';
                    tableBody.appendChild(emptyRow);
                }
            } else {
                if (noDataRow) noDataRow.remove();
            }
        }

        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(el => el.style.display = 'none');
        }, 3000);
    </script>

    <style>
        .stats-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-box {
            background: white;
            padding: 20px 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 18px;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .stat-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
        }

        .stat-icon {
            width: 65px;
            height: 65px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 28px;
        }

        .stat-info h3 {
            font-size: 32px;
            font-weight: 700;
            color: #1F2937;
            margin: 0;
            line-height: 1;
        }

        .stat-info p {
            font-size: 14px;
            color: #6B7280;
            margin: 8px 0 0 0;
            font-weight: 500;
        }

        .action-btn {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
        }

        .edit-btn {
            background: #3B82F6;
            color: white;
        }

        .edit-btn:hover {
            background: #2563EB;
            transform: translateY(-2px);
        }

        .detail-btn {
            background: #10B981;
            color: white;
        }

        .detail-btn:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        .delete-btn {
            background: #EF4444;
            color: white;
        }

        .delete-btn:hover {
            background: #DC2626;
            transform: translateY(-2px);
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

        /* MODAL STYLES */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            justify-content: center;
            align-items: center;
            z-index: 9999;
            padding: 20px;
        }

        .modal-box {
            background: white;
            border-radius: 16px;
            width: 100%;
            max-width: 900px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 30px;
        }

        .modal-title {
            font-size: 24px;
            font-weight: 600;
            color: #1F2937;
            margin: 0 0 25px 0;
            padding-bottom: 15px;
            border-bottom: 2px solid #E5E7EB;
        }

        .modal-form-content {
            max-height: 60vh;
            overflow-y: auto;
            padding-right: 10px;
        }

        .modal-input-group {
            margin-bottom: 20px;
        }

        .modal-input-group label {
            display: block;
            font-weight: 500;
            color: #374151;
            margin-bottom: 8px;
            font-size: 15px;
        }

        .modal-input-group input,
        .modal-input-group select,
        .modal-input-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #D1D5DB;
            border-radius: 8px;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s;
        }

        .modal-input-group input:focus,
        .modal-input-group select:focus,
        .modal-input-group textarea:focus {
            outline: none;
            border-color: #3B82F6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .modal-input-group select:disabled {
            background: #F3F4F6;
            cursor: not-allowed;
        }

        .modal-input-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .modal-input-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .modal-input-group.full-width {
            grid-column: 1 / -1;
        }

        .modal-actions {
            display: flex;
            gap: 15px;
            padding-top: 25px;
            border-top: 2px solid #E5E7EB;
            margin-top: 25px;
        }

        .btn-submit,
        .btn-cancel {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-submit {
            background: #10B981;
            color: white;
        }

        .btn-submit:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        .btn-cancel {
            background: #6B7280;
            color: white;
        }

        .btn-cancel:hover {
            background: #4B5563;
        }

        .required {
            color: #EF4444;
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

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #D1FAE5;
            color: #065F46;
        }

        @media (max-width: 768px) {
            .stats-container {
                grid-template-columns: 1fr;
            }

            .modal-box {
                max-width: 95%;
                padding: 20px;
            }

            .modal-input-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</body>
</html>