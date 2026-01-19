<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Cuti</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style_admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    @include('kepegawaian.partials.header')
    @include('kepegawaian.partials.navigation')

    <main class="main-content">
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="schedule-section">
            <h3>Pengajuan Cuti Perawat</h3>
            <p style="color: #6B7280; font-size: 14px; margin-bottom: 20px;">
                <i class="fas fa-info-circle"></i> Kepegawaian hanya menerima data approval dari Kepala Perawat dan Direktur, serta mencetak surat cuti yang telah disetujui.
            </p>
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
                    <tbody>
                        @forelse($requests as $index => $request)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="perawat-info">
                                    <div class="perawat-avatar">
                                        <img src="{{ asset('asset/profile_icon.png') }}" alt="Avatar">
                                    </div>
                                    <span>{{ $request->user->nama_lengkap }}</span>
                                </div>
                            </td>
                            <td>{{ $request->user->nip ?? '-' }}</td>
                            <td>{{ ucfirst($request->user->jenis_perawat ?? '-') }}</td>
                            <td style="max-width: 220px;">
                                @if(Str::contains(strtolower($request->request_reason), 'lampiran'))
                                    <span>{{ $request->request_reason }}</span>

                                    @if($request->proof_file)
                                        <br>
                                        <a
                                            href="{{ asset('asset/surat_dokter/' . $request->proof_file) }}"
                                            target="_blank"
                                            class="lihat-surat-btn"
                                        >
                                            <i class="fas fa-file-medical"></i> Lihat Surat Dokter
                                        </a>
                                    @endif
                                @else
                                    {{ $request->request_reason }}
                                @endif
                            </td>

                            <td>
                                @if($request->tanggal_cuti_mulai && $request->tanggal_cuti_selesai)
                                    {{ \Carbon\Carbon::parse($request->tanggal_cuti_mulai)->format('d/m/Y') }} - 
                                    {{ \Carbon\Carbon::parse($request->tanggal_cuti_selesai)->format('d/m/Y') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; flex-direction: column; gap: 5px;">
                                    @if($request->approved_by_kepala_perawat === 'disetujui')
                                        <span class="status-badge status-approved">
                                            <i class="fas fa-check-circle"></i> Kepala Perawat: Disetujui
                                        </span>
                                    @elseif($request->approved_by_kepala_perawat === 'ditolak')
                                        <span class="status-badge status-rejected">
                                            <i class="fas fa-times-circle"></i> Kepala Perawat: Ditolak
                                        </span>
                                    @else
                                        <span class="status-badge status-pending">
                                            <i class="fas fa-clock"></i> Kepala Perawat: Menunggu
                                        </span>
                                    @endif

                                    @if($request->approved_by_direktur === 'disetujui')
                                        <span class="status-badge status-approved">
                                            <i class="fas fa-check-circle"></i> Direktur: Disetujui
                                        </span>
                                    @elseif($request->approved_by_direktur === 'ditolak')
                                        <span class="status-badge status-rejected">
                                            <i class="fas fa-times-circle"></i> Direktur: Ditolak
                                        </span>
                                    @else
                                        <span class="status-badge status-pending">
                                            <i class="fas fa-clock"></i> Direktur: Menunggu
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($request->approved_by_kepala_perawat === 'disetujui' && $request->approved_by_direktur === 'disetujui')
                                    <form action="{{ route('kepegawaian.cetak.surat', $request->id) }}" method="GET" target="_blank">
                                        <button type="submit" class="action-btn cetak-btn btn-full">
                                            <i class="fas fa-print"></i> Cetak Surat
                                        </button>
                                    </form>
                                @else
                                    <button type="button" class="action-btn disabled-btn btn-full" disabled>
                                        <i class="fas fa-print"></i> Belum Bisa Dicetak
                                    </button>
                                    <small style="color: #6B7280; font-size: 11px; text-align: center; display: block; margin-top: 5px;">
                                        Menunggu approval lengkap
                                    </small>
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
    </main>

    <script>
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(el => el.style.display = 'none');
        }, 3000);
    </script>

    <style>
        .action-btn {
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
            justify-content: center;
            transition: all 0.3s;
            color: white;
            width: 100%;
        }
        
        .action-btn.cetak-btn {
            background: #F59E0B;
        }
        .action-btn.cetak-btn:hover {
            background: #D97706;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        }
        
        .action-btn.disabled-btn {
            background: #E5E7EB;
            color: #9CA3AF;
            cursor: not-allowed;
        }
        
        .btn-full {
            width: 100%;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }
        
        .status-approved {
            background: #D1FAE5;
            color: #065F46;
        }
        
        .status-rejected {
            background: #FEE2E2;
            color: #991B1B;
        }
        
        .status-pending {
            background: #FEF3C7;
            color: #92400E;
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            background: #D1FAE5;
            color: #065F46;
        }

        .lihat-surat-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            font-size: 12px;
            border-radius: 6px;
            background: #EFF6FF;
            color: #1D4ED8;
            text-decoration: none;
            border: 1px solid #BFDBFE;
            transition: all 0.2s;
        }

        .lihat-surat-btn:hover {
            background: #DBEAFE;
            color: #1E40AF;
        }

    </style>
</body>
</html>