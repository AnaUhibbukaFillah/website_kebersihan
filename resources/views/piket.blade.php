<!DOCTYPE html>
<html>
<head>
    <title>Jadwal Kebersihan</title>
</head>
<body>
    <h1>Daftar Jadwal Kebersihan Kelas</h1>

    <h3>Tambah Jadwal Baru</h3>
    <form action="/jadwal/simpan" method="POST">
        @csrf
        <input type="text" name="nama_siswa" placeholder="Nama Siswa" required>
        <input type="text" name="hari" placeholder="Hari" required>
        <input type="text" name="tugas" placeholder="Tugas" required>
        <button type="submit">Simpan Jadwal</button>
    </form>
    <hr>

    <table border="1" cellpadding="10">
        <tr style="background-color: #eee;">
            <th>Nama Siswa</th>
            <th>Hari</th>
            <th>Tugas</th>
        </tr>
        @foreach($semua_jadwal as $p)
        <tr>
            <td>{{ $p->nama_siswa }}</td>
            <td>{{ $p->hari }}</td>
            <td>{{ $p->tugas }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>