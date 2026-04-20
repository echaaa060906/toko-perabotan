<h2>Tambah Data</h2>

<form action="/perabotan" method="POST">
    @csrf

    Nama: <input type="text" name="nama_perabotan"><br>
    Jenis: <input type="text" name="jenis"><br>
    Stok: <input type="number" name="stok"><br>
    Harga: <input type="number" name="harga"><br>

    <button type="submit">Simpan</button>
</form>