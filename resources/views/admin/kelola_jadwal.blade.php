<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Jadwal</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style_admin.css') }}">
</head>
<body>
    @include('admin.partials.header')
    @include('admin.partials.navigation')

    <main class="main-content">
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="schedule-section">
            <div class="perawat-header">
                <h3>Jadwal Perawat</h3>
                <button class="add-perawat-btn" onclick="showAddScheduleModal()">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
            
            <div class="table-container">
                <table class="schedule-table">
                    <thead>
                        <tr>
                            <th>Perawat</th>
                            <th>Tanggal</th>
                            <th>Shift</th>
                            <th>Waktu</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schedules as $schedule)
                        <tr data-schedule-id="{{ $schedule->id }}"
                            data-user-id="{{ $schedule->user_id }}"
                            data-schedule-date="{{ $schedule->schedule_date->format('Y-m-d') }}"
                            data-shift-id="{{ $schedule->shift_id }}">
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
                            <td>
                                <div class="waktu-info">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm4.2 14.2L11 13V7h1.5v5.2l4.5 2.7-.8 1.3z"/>
                                    </svg>
                                    {{ \Carbon\Carbon::parse($schedule->shift->start_time)->format('H:i') }} - 
                                    {{ \Carbon\Carbon::parse($schedule->shift->end_time)->format('H:i') }}
                                </div>
                            </td>
                            <td>
                                <button class="edit-btn" onclick="showEditScheduleModal(this)">
                                    <i class="fas fa-pen"></i>
                                </button>
                                <form action="{{ route('admin.jadwal.destroy', $schedule->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-btn" onclick="return confirm('Hapus jadwal ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 20px;">Tidak ada jadwal</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Modal Tambah/Edit Jadwal -->
    <div id="scheduleModal" class="modal-overlay">
        <div class="modal-box">
            <h3 class="modal-title" id="modalTitle">Tambahkan Jadwal Baru</h3>
            <form id="scheduleForm" method="POST">
                @csrf
                <input type="hidden" id="schedule_id" name="schedule_id">
                <input type="hidden" id="form_method" name="_method" value="POST">
                
                <div class="modal-input-group">
                    <label for="perawat_id">Pilih Perawat</label>
                    <select id="perawat_id" name="perawat_id" required>
                        @foreach($perawat as $p)
                        <option value="{{ $p->id }}">{{ $p->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="modal-input-group">
                    <label for="tanggal">Pilih Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" required>
                </div>

                <div class="modal-input-group">
                    <label for="shift_id">Pilih Shift</label>
                    <select id="shift_id" name="shift_id" required>
                        @foreach($shifts as $shift)
                        <option value="{{ $shift->id }}">{{ $shift->shift_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-actions">
                    <button type="submit" class="btn-submit" id="submitBtn">Simpan Jadwal</button>
                    <button type="button" class="btn-cancel" onclick="hideScheduleModal()">Batal</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function showAddScheduleModal() {
            document.getElementById('modalTitle').textContent = 'Tambahkan Jadwal Baru';
            document.getElementById('submitBtn').textContent = 'Simpan Jadwal';
            document.getElementById('scheduleForm').action = '{{ route("admin.jadwal.store") }}';
            document.getElementById('form_method').value = 'POST';
            document.getElementById('scheduleForm').reset();
            document.getElementById('schedule_id').value = '';
            document.getElementById('scheduleModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function showEditScheduleModal(button) {
            const row = button.closest('tr');
            const scheduleId = row.getAttribute('data-schedule-id');
            const userId = row.getAttribute('data-user-id');
            const scheduleDate = row.getAttribute('data-schedule-date');
            const shiftId = row.getAttribute('data-shift-id');
            

            document.getElementById('modalTitle').textContent = 'Edit Jadwal';
            document.getElementById('submitBtn').textContent = 'Ubah Jadwal';
            document.getElementById('scheduleForm').action = `/admin/jadwal/update/${scheduleId}`;
            document.getElementById('form_method').value = 'PUT';
            document.getElementById('schedule_id').value = scheduleId;
            document.getElementById('perawat_id').value = userId;
            document.getElementById('tanggal').value = scheduleDate;
            document.getElementById('shift_id').value = shiftId;
           

            document.getElementById('scheduleModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        
        function hideScheduleModal() {
            document.getElementById('scheduleModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Auto hide alerts
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(el => el.style.display = 'none');
        }, 3000);
    </script>

    <style>
        .edit-btn, .delete-btn {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin: 0 4px;
        }
        .edit-btn {
            background: #3B82F6;
            color: white;
        }
        .delete-btn {
            background: #EF4444;
            color: white;
        }
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #D1FAE5;
            color: #065F46;
        }
        .alert-error {
            background: #FEE2E2;
            color: #991B1B;
        }
    </style>
</body>
</html>