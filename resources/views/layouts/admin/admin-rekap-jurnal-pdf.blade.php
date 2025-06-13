<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Log Kegiatan Mahasiswa Magang</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
            line-height: 1.4;
            font-size: 11px; /* Meningkatkan ukuran font dasar */
        }
        
        .container {
            width: 98%; /* Sedikit tingkatkan lebar container, agar pas di tengah */
            margin: 0 auto;
            background-color: #fff;
            padding: 10px; /* Mengurangi padding container */
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
        }
        
        .header {
            text-align: center;
            margin-bottom: 10px; /* Mengurangi margin bottom */
            padding-bottom: 8px; /* Mengurangi padding bottom */
            border-bottom: 1px solid #ddd;
        }
        
        .header h2 {
            margin: 0;
            font-size: 22px; /* Meningkatkan ukuran font heading */
            color: #2c3e50;
            margin-bottom: 3px;
        }
        
        .header p {
            margin: 0;
            font-size: 14px; /* Meningkatkan ukuran font */
            color: #7f8c8d;
        }
        
        .user-info {
            background-color: #f8f8f8;
            padding: 8px; /* Mengurangi padding info user */
            border-radius: 5px;
            margin-bottom: 10px; /* Mengurangi margin bottom */
            border: 1px solid #eee;
        }
        
        .user-info p {
            margin: 4px 0;
            font-size: 13px; /* Meningkatkan ukuran font */
            line-height: 1.4; /* Menyesuaikan line height */
        }
        
        .user-info strong {
            font-weight: bold;
            color: #2c3e50;
            display: inline-block;
            width: 130px; /* Menyesuaikan lebar untuk label agar titik dua sejajar dan periode magang satu baris */
            vertical-align: top;
        }
        
        table {
            width: 100%; /* Menggunakan lebar penuh */
            margin: 0 auto 8px auto; /* Mengurangi margin bottom tabel */
            border-collapse: collapse;
            table-layout: fixed;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px 10px;
            text-align: left;
            word-wrap: break-word;
            font-size: 11px; /* Meningkatkan ukuran font sel tabel */
            vertical-align: top;
            line-height: 1.2; /* Menyesuaikan line height */
        }
        
        th {
            background-color: #f2f2f2;
            color: #2c3e50;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        tr:nth-child(even) {
            background-color: #fafafa;
        }
        
        tr {
            page-break-inside: avoid; /* Mencegah baris tabel terpisah di antara halaman */
        }
        
        /* Lebar Kolom - Total harus 100% */
        .col-no {
            width: 7%;
            text-align: center;
        }
        
        .col-tanggal {
            width: 15%;
            white-space: normal;
            line-height: 1.1;
        }
        
        .col-task {
            width: 42%;
            white-space: pre-line; /* Menambahkan ini untuk mempertahankan format baris baru */
        }
        
        .col-status {
            width: 10%;
            text-align: center;
        }
        
        .col-comment {
            width: 28%;
        }
        
        /* Status Badges */
        .status-approved,
        .status-pending,
        .status-rejected {
            padding: 3px 6px;
            border-radius: 3px;
            font-weight: bold;
            display: inline-block;
            font-size: 10px; /* Meningkatkan ukuran font badge */
            white-space: nowrap;
        }

        .status-approved { background-color: #d4edda; color: #155724; }
        .status-pending { background-color: #fff3cd; color: #856404; }
        .status-rejected { background-color: #f8d7da; color: #721c24; }
        
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #eee;
            font-size: 11px; /* Meningkatkan ukuran font footer */
            color: #7f8c8d;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Rekap Log Kegiatan Mahasiswa</h2>
            <p>Internship IT Telkomsat</p>
        </div>

        <div class="user-info">
            <p><strong>Nama:</strong> {{ $user->name }}</p>
            <p><strong>Jobdesk:</strong> {{ $perencanaan->jobdesk ?? '-' }}</p>
            <p><strong>Periode Magang:</strong> {{ \Carbon\Carbon::parse($perencanaan->tanggal_mulai)->format('d M Y') }} s.d. {{ \Carbon\Carbon::parse($perencanaan->tanggal_akhir)->format('d M Y') }}</p>
            <p><strong>Asal Kampus:</strong> {{ $profile->asal_kampus ?? '-' }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th class="col-no">No</th>
                    <th class="col-tanggal">Tanggal</th>
                    <th class="col-task">Task</th>
                    <th class="col-status">Status</th>
                    <th class="col-comment">Komentar Reviewer</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jurnals as $index => $jurnal)
                <tr>
                    <td class="col-no">{{ $index + 1 }}</td>
                    <td class="col-tanggal">
                        {{ \Carbon\Carbon::parse($jurnal->tanggal_mulai)->format('d M Y') }} <br/>
                        s.d. <br/>
                        {{ \Carbon\Carbon::parse($jurnal->tanggal_akhir)->format('d M Y') }}
                    </td>
                    <td class="col-task">{{ $jurnal->task }}</td>
                    <td class="col-status">
                        <span class="status-{{ strtolower($jurnal->status) }}">
                            {{ $jurnal->status }}
                        </span>
                    </td>
                    <td class="col-comment">{{ $jurnal->reviewer_comment ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="footer">
            <p>Dicetak pada: {{ now()->setTimezone('Asia/Jakarta')->format('d/m/Y') }}</p>
        </div>
    </div>
</body>
</html>