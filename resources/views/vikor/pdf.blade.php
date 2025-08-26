<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Hasil Perengkingan VIKOR</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            background: #fff;
            padding: 20px;
        }

        .header {
            text-align: center;
            padding-bottom: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #444;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
            color: #2c3e50;
        }

        .header p {
            margin: 0;
            font-size: 14px;
            color: #777;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
            font-size: 14px;
        }

        th {
            background: #3498db;
            color: white;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>📊 Hasil Perengkingan VIKOR</h1>
        <p>Dihasilkan secara otomatis oleh sistem pendukung keputusan</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Peringkat</th>
                <th>Alternatif</th>
                <th>Nilai Q</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ranking as $item)
                <tr class="{{ $item['rank'] == 1 ? 'rank-1' : '' }}">
                    <td>{{ $item['rank'] }}</td>
                    <td>{{ $item['alternatif'] }}</td>
                    <td>{{ number_format($item['Q_value'], 4) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p style="margin-top: 20px; font-size: 12px; text-align: center; color: #888;">
        Dicetak pada {{ now()->format('d M Y H:i') }}
    </p>
</body>

</html>
