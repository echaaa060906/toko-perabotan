<!DOCTYPE html>
<html>
<head>
    <title>Detail Perabotan</title>
</head>
<body>

<h2>Detail Perabotan</h2>

<p><b>Nama:</b> {{ $data->nama_perabotan }}</p>
<p><b>Jenis:</b> {{ $data->jenis }}</p>
<p><b>Stok:</b> {{ $data->stok }}</p>
<p><b>Harga:</b> {{ $data->harga }}</p>

<a href="/perabotan">Kembali</a>

</body>
</html>