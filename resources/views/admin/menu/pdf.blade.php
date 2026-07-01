<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Menu - BOBY RESTO MEDAN</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #800000; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #800000; font-size: 24px; text-transform: uppercase; }
        .header p { margin: 5px 0 0 0; color: #666; font-size: 11px; }
        .table-menu { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table-menu th, .table-menu td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .table-menu th { background-color: #800000; color: white; text-transform: uppercase; font-size: 11px; }
        .table-menu tr:nth-child(even) { background-color: #f9f9f9; }
        .footer { text-align: right; margin-top: 40px; font-size: 11px; color: #555; }
    </style>
</head>
<body>

    <div class="header">
        <h2>BOBY RESTO MEDAN</h2>
        <p>Laporan Data Menu Restoran Resto Medan — Universitas Pamulang</p>
        <p style="font-size: 10px; color: #999;">Dicetak pada tanggal: {{ date('d-m-Y H:i') }} WIB</p>
    </div>

    <table class="table-menu">
        <thead>
            <tr>
                <th style="width: 5%; text-align: center;">No</th>
                <th style="width: 30%;">Nama Menu</th>
                <th style="width: 20%;">Kategori</th>
                <th style="width: 20%;">Harga</th>
                <th style="width: 25%;">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach($menus as $row)
            <tr>
                <td style="text-align: center;">{{ $no++ }}</td>
                <td style="font-weight: bold;">{{ $row->nama_menu }}</td>
                <td>{{ $row->kategori }}</td>
                <td>Rp {{ number_format($row->harga, 0, ',', '.') }}</td>
                <td>{{ $row->deskripsi ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Mengetahui,</p>
        <br><br><br>
        <p style="font-weight: bold; text-decoration: underline;">Boby Regielma Ginting</p>
        <p style="font-size: 10px; color: #777;">Admin Resto & Merchant</p>
    </div>

</body>
</html>
