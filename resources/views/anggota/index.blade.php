<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <h2>Daftar Anggota</h2>
    <table class="table" >
        <thead>
            <tr>
                <th>No. </th>
                <th>Nama</th>
                <th>Email</th>
                <th>Foto</th>
                <th>Actioin</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($anggotas as $anggota)
            <tr>
                <td>{{ $loop->iteration}}</td>
                <td>{{ $anggota->nama}}</td>
                <td>{{ $anggota->email}}</td>
                <td>{{ $anggota->foto_profil}}</td>
                <td>show Edit Delete</td>
            </tr>
            @empty
            <tr>
                <td colspan="5">Data anggota tidak ditemukan</td>
            </tr>
            @endforelse

            
        </tbody>
    </table>
</body>
</html>
