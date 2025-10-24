<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Request Bulanan</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 20px;
        }
        h2 {
            text-align: center;
            margin-bottom: 10px;
        }
        p.sub-title {
            text-align: center;
            font-size: 11px;
            color: #555;
            margin-top: 0;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        table, th, td {
            border: 1px solid #555;
        }
        th, td {
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        tr:nth-child(even) td {
            background-color: #fafafa;
        }
        .text-center {
            text-align: center;
        }
        .small {
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>

    <h2>Laporan Request Bulanan</h2>
    <p class="sub-title">
        Bulan: {{ $month ? date('F', mktime(0,0,0,$month,1)) : 'Semua' }} | Tahun: {{ $year ?? date('Y') }}
    </p>

    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>User</th>
                <th>Kategori</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Tanggal Request</th>
                <th>Case Closed</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $index => $req)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $req['user'] }}</td>
                <td>{{ $req['category'] }}</td>
                <td>{{ $req['description'] }}</td>
                <td>{{ $req['status'] }}</td>
                <td>{{ $req['priority'] }}</td>
                <td>{{ $req['date'] }}</td>
                <td>{{ $req['case_closed'] }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Tidak ada data untuk bulan/tahun ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <p class="small" style="margin-top: 20px;">
        Laporan ini dihasilkan otomatis oleh sistem. Semua data mencerminkan status terbaru.
    </p>

</body>
</html>
