<h2>Tambah Penyewa</h2>

<form action="/penyewa" method="POST">
@csrf

<table>
    <tr>
        <td>Nama</td>
        <td><input type="text" name="nama"></td>
    </tr>

    <tr>
        <td>Username</td>
        <td><input type="text" name="username"></td>
    </tr>

    <tr>
        <td>No HP</td>
        <td><input type="text" name="no_hp"></td>
    </tr>

    <tr>
        <td>Password</td>
        <td><input type="password" name="password"></td>
    </tr>

    <tr>
        <td></td>
        <td><button type="submit">Simpan</button></td>
    </tr>
</table>

</form>