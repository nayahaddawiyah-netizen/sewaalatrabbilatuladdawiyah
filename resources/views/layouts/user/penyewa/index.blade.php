<h2>Data Penyewa</h2>

<a href="/penyewa/create" style="padding:8px;background:green;color:white;text-decoration:none;">
    + Tambah Penyewa
</a>

<br><br>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Username</th>
        <th>No HP</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $d)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $d->nama }}</td>
        <td>{{ $d->username }}</td>
        <td>{{ $d->no_hp }}</td>
        <td>
            <a href="/penyewa/{{ $d->id }}" style="color:blue;">Detail</a>
            <a href="/penyewa/{{ $d->id }}/edit" style="color:orange;">Edit</a>

            <form action="/penyewa/{{ $d->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button style="color:red;">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>