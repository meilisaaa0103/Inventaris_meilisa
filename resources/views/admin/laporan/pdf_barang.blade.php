<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Barang</title>
</head>
<body>

    <center>
        <img src="{{ public_path('sbadmin/img/logo.png') }}" width="100">
        <h1>Laporan Barang</h1>
    </center>

    <table width="100%" cellpadding="10" cellspacing="0" border="1">
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Stok</th>
        </tr>

        @foreach ($data as $key => $item)
            <tr>
                <td align="center">{{$key + 1}}</td>
                <td align="center">{{$item->kode_barang}}</td>
                <td align="center">{{$item->nama_barang}}</td>
                <td align="center">{{$item->stok}}</td>
            </tr>
        @endforeach
    </table>

</body>
</html>