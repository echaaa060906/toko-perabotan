<h2>Edit Data</h2>

<form action="/perabotan/{{ $data->id }}" method="POST">
    @csrf
    @method('PUT')

    Nama: <input type="text" name="nama_perabotan" value="{{ $data->nama_perabotan }}"><br>
    Jenis: <input type="text" name="jenis" value="{{ $data->jenis }}"><br>
    Stok: <input type="number" name="stok" value="{{ $data->stok }}"><br>
    Harga: <input type="number" name="harga" value="{{ $data->harga }}"><br>

    <button type="submit">Update</button>
</form>