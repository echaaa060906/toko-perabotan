<h2>Data Perabotan</h2>

<a href="/perabotan/create">Tambah Data</a>

<table border="1">
    <tr>
        <th>Nama</th>
        <th>Jenis</th>
        <th>Stok</th>
        <th>Harga</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $item)
    <tr>
        <td>{{ $item->nama_perabotan }}</td>
        <td>{{ $item->jenis }}</td>
        <td>{{ $item->stok }}</td>
        <td>{{ $item->harga }}</td>
        <td>
            <a href="/perabotan/{{ $item->id }}">Detail</a>
            <a href="/perabotan/{{ $item->id }}/edit">Edit</a>

            <form action="/perabotan/{{ $item->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>