<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Perawat</title>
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
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Form Edit Perawat -->
        <div class="form-section">
            <div class="form-header">
                <h3><i class="fas fa-user-edit"></i> Edit Data Perawat</h3>
                <p>Update informasi perawat {{ $perawat->nama_lengkap }}</p>
            </div>

            <form action="{{ route('kepegawaian.update.perawat', $perawat->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <!-- Nama Lengkap -->
                    <div class="form-group full-width">
                        <label for="nama_lengkap">Nama Lengkap <span class="required">*</span></label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" 
                               value="{{ old('nama_lengkap', $perawat->nama_lengkap) }}" required>
                    </div>

                    <!-- NIP -->
                    <div class="form-group">
                        <label for="nip">NIP <span class="required">*</span></label>
                        <input type="text" id="nip" name="nip" 
                               value="{{ old('nip', $perawat->nip) }}" required>
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin <span class="required">*</span></label>
                        <select id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin', $perawat->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin', $perawat->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <!-- Tempat Lahir -->
                    <div class="form-group">
                        <label for="tempat_lahir">Tempat Lahir <span class="required">*</span></label>
                        <input type="text" id="tempat_lahir" name="tempat_lahir" 
                               value="{{ old('tempat_lahir', $perawat->tempat_lahir) }}" required>
                    </div>

                    <!-- Tanggal Lahir -->
                    <div class="form-group">
                        <label for="tanggal_lahir">Tanggal Lahir <span class="required">*</span></label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" 
                               value="{{ old('tanggal_lahir', $perawat->tanggal_lahir) }}" required>
                    </div>

                    <!-- Alamat -->
                    <div class="form-group full-width">
                        <label for="alamat">Alamat <span class="required">*</span></label>
                        <textarea id="alamat" name="alamat" rows="3" required>{{ old('alamat', $perawat->alamat) }}</textarea>
                    </div>

                    <!-- No Telepon -->
                    <div class="form-group">
                        <label for="no_telepon">No. Telepon <span class="required">*</span></label>
                        <input type="text" id="no_telepon" name="no_telepon" 
                               value="{{ old('no_telepon', $perawat->no_telepon) }}" required>
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" 
                               value="{{ old('email', $perawat->email) }}">
                    </div>

                    <!-- Pendidikan -->
                    <div class="form-group">
                        <label for="pendidikan">Pendidikan Terakhir <span class="required">*</span></label>
                        <select id="pendidikan" name="pendidikan" required>
                            <option value="">Pilih Pendidikan</option>
                            <option value="D3 Keperawatan" {{ old('pendidikan', $perawat->pendidikan) == 'D3 Keperawatan' ? 'selected' : '' }}>D3 Keperawatan</option>
                            <option value="S1 Keperawatan" {{ old('pendidikan', $perawat->pendidikan) == 'S1 Keperawatan' ? 'selected' : '' }}>S1 Keperawatan</option>
                            <option value="Ners" {{ old('pendidikan', $perawat->pendidikan) == 'Ners' ? 'selected' : '' }}>Ners</option>
                            <option value="S2 Keperawatan" {{ old('pendidikan', $perawat->pendidikan) == 'S2 Keperawatan' ? 'selected' : '' }}>S2 Keperawatan</option>
                        </select>
                    </div>

                    <!-- Jenis Perawat -->
                    <div class="form-group">
                        <label for="jenis_perawat">Posisi <span class="required">*</span></label>
                        <select id="jenis_perawat" name="jenis_perawat" required>
                            <option value="">Pilih Posisi</option>
                            <option value="perawat umum" {{ old('jenis_perawat', $perawat->jenis_perawat) == 'perawat umum' ? 'selected' : '' }}>Perawat Umum</option>
                            <option value="perawat gigi" {{ old('jenis_perawat', $perawat->jenis_perawat) == 'perawat gigi' ? 'selected' : '' }}>Perawat Gigi</option>
                        </select>
                    </div>

                    <!-- Tanggal Masuk -->
                    <div class="form-group">
                        <label for="tanggal_masuk">Tanggal Masuk <span class="required">*</span></label>
                        <input type="date" id="tanggal_masuk" name="tanggal_masuk" 
                               value="{{ old('tanggal_masuk', $perawat->tanggal_masuk) }}" required>
                    </div>

                    <!-- Status Aktif -->
                    <div class="form-group">
                        <label for="status_aktif">Status <span class="required">*</span></label>
                        <select id="status_aktif" name="status_aktif" required>
                            <option value="aktif" {{ old('status_aktif', $perawat->status_aktif) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="tidak aktif" {{ old('status_aktif', $perawat->status_aktif) == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('kepegawaian.dashboard') }}" class="btn-cancel">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </main>

    <script>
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

        .form-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .form-header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #E5E7EB;
        }

        .form-header h3 {
            font-size: 24px;
            font-weight: 600;
            color: #1F2937;
            margin: 0 0 8px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-header p {
            color: #6B7280;
            margin: 0;
            font-size: 14px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-weight: 500;
            color: #374151;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .required {
            color: #EF4444;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 12px 16px;
            border: 1px solid #D1D5DB;
            border-radius: 8px;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3B82F6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            padding-top: 20px;
            border-top: 2px solid #E5E7EB;
        }

        .btn-submit,
        .btn-cancel {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            text-decoration: none;
        }

        .btn-submit {
            background: #10B981;
            color: white;
        }

        .btn-submit:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .btn-cancel {
            background: #6B7280;
            color: white;
        }

        .btn-cancel:hover {
            background: #4B5563;
            transform: translateY(-2px);
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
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
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn-submit,
            .btn-cancel {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</body>
</html>