<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Perawat</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style_admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    @include('kepegawaian.partials.header')
    @include('kepegawaian.partials.navigation')

    <main class="main-content">
        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="{{ route('kepegawaian.dashboard') }}">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar Perawat
            </a>
        </div>

        <!-- Alert Messages -->
        @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
        @endif

        <div class="detail-container">
            <!-- Informasi Perawat -->
            <div class="info-card">
                <div class="card-header">
                    <h3><i class="fas fa-user-circle"></i> Informasi Perawat</h3>
                    <a href="{{ route('kepegawaian.edit.perawat', $perawat->id) }}" class="btn-edit-small">
                        <i class="fas fa-edit"></i> Edit Data
                    </a>
                </div>
                <div class="info-grid">
                    <div class="info-item">
                        <label>Nama Lengkap</label>
                        <p>{{ $perawat->nama_lengkap }}</p>
                    </div>
                    <div class="info-item">
                        <label>NIP</label>
                        <p>{{ $perawat->nip ?? '-' }}</p>
                    </div>
                    <div class="info-item">
                        <label>Jenis Kelamin</label>
                        <p>{{ $perawat->jenis_kelamin ?? '-' }}</p>
                    </div>
                    <div class="info-item">
                        <label>Tempat, Tanggal Lahir</label>
                        <p>
                            {{ $perawat->tempat_lahir ?? '-' }}
                            @if($perawat->tanggal_lahir)
                                , {{ \Carbon\Carbon::parse($perawat->tanggal_lahir)->locale('id')->isoFormat('D MMMM YYYY') }}
                            @endif
                        </p>
                    </div>
                    <div class="info-item full-width">
                        <label>Alamat</label>
                        <p>{{ $perawat->alamat ?? '-' }}</p>
                    </div>
                    <div class="info-item">
                        <label>No. Telepon</label>
                        <p>{{ $perawat->no_telepon ?? '-' }}</p>
                    </div>
                    <div class="info-item">
                        <label>Email</label>
                        <p>{{ $perawat->email ?? '-' }}</p>
                    </div>
                    <div class="info-item">
                        <label>Pendidikan</label>
                        <p>{{ $perawat->pendidikan ?? '-' }}</p>
                    </div>
                    <div class="info-item">
                        <label>Posisi</label>
                        <p>
                            @if($perawat->jenis_perawat)
                                <span class="badge-position">{{ ucfirst($perawat->jenis_perawat) }}</span>
                            @else
                                -
                            @endif
                        </p>
                    </div>
                    <div class="info-item">
                        <label>Tanggal Masuk</label>
                        <p>
                            @if($perawat->tanggal_masuk)
                                {{ \Carbon\Carbon::parse($perawat->tanggal_masuk)->locale('id')->isoFormat('D MMMM YYYY') }}
                            @else
                                -
                            @endif
                        </p>
                    </div>
                    <div class="info-item">
                        <label>Status</label>
                        <p>
                            <span class="badge-status {{ $perawat->status_aktif == 'aktif' ? 'aktif' : 'tidak-aktif' }}">
                                {{ ucfirst($perawat->status_aktif) }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Dokumen Perawat -->
            <div class="document-card">
                <div class="card-header">
                    <h3><i class="fas fa-folder-open"></i> Dokumen Perawat</h3>
                    <button class="btn-upload" onclick="showUploadModal()">
                        <i class="fas fa-upload"></i> Upload Dokumen
                    </button>
                </div>

                <div class="document-list">
                    @php
                        $files = json_decode($perawat->dokumen_files, true) ?? [];
                    @endphp

                    @if(count($files) > 0)
                        @foreach($files as $index => $file)
                        <div class="document-item">
                            <div class="doc-icon">
                                @if(str_contains($file['original_name'], '.pdf'))
                                    <i class="fas fa-file-pdf" style="color: #EF4444;"></i>
                                @else
                                    <i class="fas fa-file-word" style="color: #3B82F6;"></i>
                                @endif
                            </div>
                            <div class="doc-info">
                                <h4>{{ $file['nama'] }}</h4>
                                <p>
                                    <span>{{ $file['original_name'] }}</span>
                                    <span class="doc-date">
                                        <i class="fas fa-clock"></i> 
                                        {{ \Carbon\Carbon::parse($file['uploaded_at'])->locale('id')->diffForHumans() }}
                                    </span>
                                </p>
                            </div>
                            <div class="doc-actions">
                                <a href="{{ asset('storage/' . $file['path']) }}" target="_blank" class="btn-view" title="Lihat Dokumen">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ asset('storage/' . $file['path']) }}" download class="btn-download" title="Download">
                                    <i class="fas fa-download"></i>
                                </a>
                                <form action="{{ route('kepegawaian.delete.file', [$perawat->id, $index]) }}" method="POST" 
                                    onsubmit="return confirm('Hapus dokumen?')" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete-doc" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="empty-state">
                            <i class="fas fa-folder-open"></i>
                            <p>Belum ada dokumen yang diupload</p>
                            <button class="btn-upload-large" onclick="showUploadModal()">
                                <i class="fas fa-upload"></i> Upload Dokumen Pertama
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Upload Dokumen -->
    <div id="uploadModal" class="modal-overlay">
        <div class="modal-box">
            <h3 class="modal-title"><i class="fas fa-upload"></i> Upload Dokumen</h3>
            <form action="{{ route('kepegawaian.upload.file', $perawat->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="modal-input-group">
                    <label for="nama_file">Nama Dokumen <span class="required">*</span></label>
                    <input type="text" id="nama_file" name="nama_file" placeholder="Contoh: Sertifikat Pelatihan" required>
                    <small>Berikan nama yang jelas untuk dokumen ini</small>
                </div>

                <div class="modal-input-group">
                    <label for="file">Pilih File <span class="required">*</span></label>
                    <div class="file-input-wrapper">
                        <input type="file" id="file" name="file" accept=".pdf,.doc,.docx" required onchange="updateFileName(this)">
                        <label for="file" class="file-input-label">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span id="fileNameDisplay">Pilih file PDF atau Word (Max 5MB)</span>
                        </label>
                    </div>
                    <small>Format: PDF, DOC, DOCX (Maksimal 5MB)</small>
                </div>

                <div class="modal-actions">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-upload"></i> Upload
                    </button>
                    <button type="button" class="btn-cancel" onclick="hideUploadModal()">
                        <i class="fas fa-times"></i> Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showUploadModal() {
            document.getElementById('uploadModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function hideUploadModal() {
            document.getElementById('uploadModal').style.display = 'none';
            document.body.style.overflow = 'auto';
            document.getElementById('file').value = '';
            document.getElementById('fileNameDisplay').textContent = 'Pilih file PDF atau Word (Max 5MB)';
        }

        function updateFileName(input) {
            const fileName = input.files[0]?.name || 'Pilih file PDF atau Word (Max 5MB)';
            document.getElementById('fileNameDisplay').textContent = fileName;
        }

        // Auto hide alerts
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(el => el.style.display = 'none');
        }, 5000);
    </script>

    <style>
        .breadcrumb {
            margin-bottom: 20px;
        }

        .breadcrumb a {
            color: #6B7280;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            transition: color 0.3s;
        }

        .breadcrumb a:hover {
            color: #3B82F6;
        }

        .detail-container {
            display: grid;
            gap: 25px;
        }

        .info-card,
        .document-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #E5E7EB;
        }

        .card-header h3 {
            font-size: 20px;
            font-weight: 600;
            color: #1F2937;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-edit-small {
            padding: 8px 16px;
            background: #3B82F6;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s;
        }

        .btn-edit-small:hover {
            background: #2563EB;
            transform: translateY(-2px);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-item.full-width {
            grid-column: 1 / -1;
        }

        .info-item label {
            font-size: 13px;
            color: #6B7280;
            font-weight: 500;
            margin-bottom: 6px;
        }

        .info-item p {
            font-size: 15px;
            color: #1F2937;
            margin: 0;
            font-weight: 500;
        }

        .badge-position {
            display: inline-block;
            padding: 4px 12px;
            background: #DBEAFE;
            color: #1E40AF;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
        }

        .badge-status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
        }

        .badge-status.aktif {
            background: #D1FAE5;
            color: #065F46;
        }

        .badge-status.tidak-aktif {
            background: #FEE2E2;
            color: #991B1B;
        }

        .btn-upload {
            padding: 10px 20px;
            background: #10B981;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-upload:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        .document-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .document-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: #F9FAFB;
            border: 1px solid #E5E7EB;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .document-item:hover {
            background: #F3F4F6;
            border-color: #D1D5DB;
            transform: translateX(5px);
        }

        .doc-icon {
            font-size: 32px;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border-radius: 8px;
        }

        .doc-info {
            flex: 1;
        }

        .doc-info h4 {
            margin: 0 0 5px 0;
            font-size: 16px;
            font-weight: 600;
            color: #1F2937;
        }

        .doc-info p {
            margin: 0;
            font-size: 13px;
            color: #6B7280;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .doc-date {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .doc-actions {
            display: flex;
            gap: 8px;
        }

        .btn-view,
        .btn-download,
        .btn-delete-doc {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
        }

        .btn-view {
            background: #3B82F6;
            color: white;
        }

        .btn-view:hover {
            background: #2563EB;
            transform: translateY(-2px);
        }

        .btn-download {
            background: #10B981;
            color: white;
        }

        .btn-download:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        .btn-delete-doc {
            background: #EF4444;
            color: white;
        }

        .btn-delete-doc:hover {
            background: #DC2626;
            transform: translateY(-2px);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #9CA3AF;
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
        }

        .empty-state p {
            font-size: 16px;
            margin: 0 0 20px 0;
        }

        .btn-upload-large {
            padding: 12px 24px;
            background: #10B981;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }

        .btn-upload-large:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        /* Modal Styles */
        .file-input-wrapper {
            position: relative;
        }

        .file-input-wrapper input[type="file"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .file-input-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            background: #F9FAFB;
            border: 2px dashed #D1D5DB;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .file-input-label:hover {
            background: #F3F4F6;
            border-color: #3B82F6;
        }

        .file-input-label i {
            font-size: 32px;
            color: #6B7280;
            margin-bottom: 10px;
        }

        .file-input-label span {
            color: #6B7280;
            font-size: 14px;
        }

        .modal-input-group small {
            display: block;
            margin-top: 8px;
            font-size: 12px;
            color: #6B7280;
        }

        .required {
            color: #EF4444;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #D1FAE5;
            color: #065F46;
            border-left: 4px solid #10B981;
        }

        .alert-error {
            background: #FEE2E2;
            color: #991B1B;
            border-left: 4px solid #EF4444;
        }

        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
            }

            .doc-actions {
                flex-direction: column;
            }
        }
    </style>
</body>
</html>