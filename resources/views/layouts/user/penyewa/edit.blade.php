<h2>Edit Penyewa</h2>

<form action="/penyewa/{{ $data->id }}" method="POST">
@csrf
@method('PUT')

<table>
    <tr>
        <td>Nama</td>
        <td><input type="text" name="nama" value="{{ $data->nama }}"></td>
    </tr>

    <tr>
        <td>Username</td>
        <td><input type="text" name="username" value="{{ $data->username }}"></td>
    </tr>

    <tr>
        <td>No HP</td>
        <td><input type="text" name="no_hp" value="{{ $data->no_hp }}"></td>
    </tr>

    <tr>
        <td></td>
        <td><button type="submit">Update</button></td>
    </tr>
</table>

</form>