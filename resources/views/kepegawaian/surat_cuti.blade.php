<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Surat Permohonan Cuti</title>
    <style>
        @page {
            margin: 1.5cm 2cm;
            size: A4;
        }
        body {
            font-family: 'Times New Roman', serif;
            font-size: 11pt;
            line-height: 1.3;
            margin: 0;
            padding: 0;
        }
        
        /* KOP SURAT */
        .kop-surat {
            display: table;
            width: 100%;
            border-bottom: 3px solid #000;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .kop-logo {
            display: table-cell;
            width: 115px;
            vertical-align: middle;
            text-align: center;
        }
        .kop-logo img {
            width: 190px;
            height: auto;
        }
        .kop-text {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
            padding-left: 10px;
        }
        .kop-text h2 {
            margin: 0;
            font-size: 13pt;
            font-weight: bold;
            color: #2c5f2d;
        }
        .kop-text h3 {
            margin: 2px 0;
            font-size: 12pt;
            font-weight: bold;
            color: #000;
        }
        .kop-text p {
            margin: 1px 0;
            font-size: 9pt;
            color: #333;
        }
        
        /* NOMOR SURAT */
        .nomor-section {
            margin: 10px 0 8px 0;
        }
        .nomor-section table {
            width: 100%;
        }
        .nomor-section td {
            padding: 1px 0;
            font-size: 10pt;
        }
        .nomor-section td:first-child {
            width: 80px;
        }
        .nomor-section td:nth-child(2) {
            width: 10px;
        }
        
        /* ISI SURAT */
        .tujuan-surat {
            margin: 10px 0;
            font-size: 10pt;
        }
        .tujuan-surat p {
            margin: 1px 0;
            line-height: 1.3;
        }
        
        .isi-surat {
            text-align: justify;
            font-size: 10pt;
            line-height: 1.4;
        }
        .isi-surat p {
            margin: 6px 0;
            text-indent: 40px;
        }
        .isi-surat p.no-indent {
            text-indent: 0;
        }
        
        /* DATA PEMOHON */
        .data-pemohon {
            margin: 8px 0 8px 40px;
        }
        .data-pemohon table {
            border-collapse: collapse;
            font-size: 10pt;
        }
        .data-pemohon td {
            padding: 1px 0;
            vertical-align: top;
        }
        .data-pemohon td:first-child {
            width: 120px;
        }
        .data-pemohon td:nth-child(2) {
            width: 10px;
        }
        
        /* TANDA TANGAN */
        .ttd-section {
            margin-top: 15px;
            display: table;
            width: 100%;
        }
        .ttd-box {
            display: table-cell;
            width: 50%;
            text-align: center;
            vertical-align: top;
        }
        .ttd-box p {
            margin: 2px 0;
            font-size: 10pt;
        }
        .ttd-image {
            height: 65px;
            margin: 5px 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .ttd-image img {
            max-height: 80px;
            max-width: 140px;
        }
        .ttd-name {
            font-weight: bold;
            text-decoration: underline;
            font-size: 10pt;
            margin-top: 2px;
        }
        
        /* PERSETUJUAN DIREKTUR */
        .ttd-direktur {
            margin-top: 12px;
            text-align: center;
        }
        
        /* FOOTER */
        .footer-note {
            margin-top: 12px;
            padding-top: 6px;
            border-top: 1px solid #ddd;
            font-size: 8pt;
            color: #666;
        }
        .footer-note p {
            margin: 2px 0;
        }
    </style>
</head>
<body>
    <!-- KOP SURAT -->
    <div class="kop-surat">
        <div class="kop-logo">
            {{-- Jika ada logo, tampilkan --}}
            @if(file_exists(public_path('asset/logo_rsgm.png')))
                <img src="{{ public_path('asset/logo_rsgm.png') }}" alt="Logo RSGM">
            @endif
        </div>
        <div class="kop-text">
            <h2>RUMAH SAKIT GIGI DAN MULUT (RSGM)</h2>
            <h3>UNIVERSITAS MUHAMMADIYAH SEMARANG</h3>
            <p>Jl. Kedungmundu Raya No. 18 Semarang 50273 | Telp: (024) 76740287</p>
            <p>Email: rsgm@unimus.ac.id | Website: www.rsgm.unimus.ac.id</p>
        </div>
    </div>

    <!-- NOMOR SURAT -->
    <div class="nomor-section">
        <table>
            <tr>
                <td>Nomor</td>
                <td>:</td>
                <td>{{ $request->nomor_surat ?? '........................' }}</td>
            </tr>
            <tr>
                <td>Lampiran</td>
                <td>:</td>
                <td>-</td>
            </tr>
            <tr>
                <td>Hal</td>
                <td>:</td>
                <td><strong>Permohonan Perubahan Jadwal / Cuti</strong></td>
            </tr>
        </table>
    </div>

    <!-- TUJUAN SURAT -->
    <div class="tujuan-surat">
        <p style="text-align: right; margin-bottom: 8px;">
            Semarang, {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY') }}
        </p>
        <p>Kepada Yth,<br>
        <strong>Kepala Perawat</strong><br>
        RSGM Universitas Muhammadiyah Semarang<br>
        Di tempat</p>
    </div>

    <!-- ISI SURAT -->
    <div class="isi-surat">
        <p class="no-indent"><em>Assalamu'alaikum wr. wb.</em></p>
        <p class="no-indent">Dengan hormat,</p>

        <p>Yang bertanda tangan di bawah ini:</p>

        <div class="data-pemohon">
            <table>
                <tr>
                    <td>Nama</td>
                    <td>:</td>
                    <td><strong>{{ $request->user->nama_lengkap }}</strong></td>
                </tr>
                <tr>
                    <td>NIP</td>
                    <td>:</td>
                    <td>{{ $request->user->nip ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Jabatan</td>
                    <td>:</td>
                    <td>{{ ucfirst($request->user->jenis_perawat ?? 'Perawat') }}</td>
                </tr>
                <tr>
                    <td>Jadwal Terjadwal</td>
                    <td>:</td>
                    <td>{{ $request->schedule->schedule_date->format('d/m/Y') }} 
                        ({{ $request->schedule->shift->shift_name }}, 
                        {{ \Carbon\Carbon::parse($request->schedule->shift->start_time)->format('H:i') }}-{{ \Carbon\Carbon::parse($request->schedule->shift->end_time)->format('H:i') }})
                    </td>
                </tr>
                @if($request->tanggal_cuti_mulai && $request->tanggal_cuti_selesai)
                <tr>
                    <td>Periode Cuti</td>
                    <td>:</td>
                    <td><strong>{{ \Carbon\Carbon::parse($request->tanggal_cuti_mulai)->format('d/m/Y') }} 
                        s/d {{ \Carbon\Carbon::parse($request->tanggal_cuti_selesai)->format('d/m/Y') }}</strong>
                    </td>
                </tr>
                @endif
            </table>
        </div>

        <p>Dengan ini mengajukan permohonan perubahan jadwal / cuti dengan alasan sebagai berikut:</p>

        <p>{{ $request->request_reason }}</p>

        <p>Demikian surat permohonan ini kami sampaikan. Atas perhatian dan persetujuan Bapak/Ibu, kami ucapkan terima kasih.</p>

        <p class="no-indent"><em>Wassalamu'alaikum wr. wb.</em></p>
    </div>

    <!-- TANDA TANGAN -->
    <div class="ttd-section">
        <!-- TTD Pemohon (Kiri) -->
        <div class="ttd-box">
            <p>Pemohon,</p>
            <div class="ttd-image">
                {{-- Space untuk tanda tangan pemohon --}}
            </div>
            <p class="ttd-name">{{ $request->user->nama_lengkap }}</p>
            <p style="font-size: 9pt;">NIP: {{ $request->user->nip ?? '-' }}</p>
        </div>

        <!-- TTD Kepala Perawat (Kanan) -->
        <div class="ttd-box">
            <p>Mengetahui,<br><strong>Kepala Perawat</strong></p>
            <div class="ttd-image">
                @if($request->ttd_kepala_perawat)
                    @php
                        $ttdPath = storage_path('app/public/' . $request->ttd_kepala_perawat);
                        if(file_exists($ttdPath)) {
                            $imageData = base64_encode(file_get_contents($ttdPath));
                            $imageMime = mime_content_type($ttdPath);
                            echo '<img src="data:' . $imageMime . ';base64,' . $imageData . '" alt="TTD Kepala Perawat">';
                        }
                    @endphp
                @endif
            </div>
            <p class="ttd-name">
                {{ \App\Models\User::where('posisi', 'kepala perawat')->first()->nama_lengkap ?? '(...............................)' }}
            </p>
        </div>
    </div>

    <!-- PERSETUJUAN DIREKTUR -->
    <div class="ttd-direktur">
        <p style="font-size: 10pt; margin: 2px 0;"><strong>Menyetujui,</strong></p>
        <p style="font-size: 10pt; margin: 2px 0;"><strong>Direktur RSGM Unimus</strong></p>
        <div class="ttd-image" style="margin: 3px auto;">
            @if($request->ttd_direktur)
                @php
                    $ttdDirPath = storage_path('app/public/' . $request->ttd_direktur);
                    if(file_exists($ttdDirPath)) {
                        $imageDirData = base64_encode(file_get_contents($ttdDirPath));
                        $imageDirMime = mime_content_type($ttdDirPath);
                        echo '<img src="data:' . $imageDirMime . ';base64,' . $imageDirData . '" alt="TTD Direktur">';
                    }
                @endphp
            @endif
        </div>
        <p class="ttd-name" style="font-size: 10pt;">
            {{ \App\Models\User::where('posisi', 'direktur')->first()->nama_lengkap ?? 'Direktur RSGM' }}
        </p>
    </div>
</body>
</html>