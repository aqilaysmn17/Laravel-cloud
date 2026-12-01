<!doctype html>
<html>
<head>
    <title>Inventaris Alat</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="container mt-5">
    <h3>Daftar Inventaris Alat</h3>
    <a href="{{ route('alat.create') }}" class="btn btn-primary mb-3">+ Tambah Alat</a>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Alat</th>
                <th>Tahun</th>
                <th>Merek</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($alats as $i => $a)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $a->nama_alat }}</td>
                <td>{{ $a->tahun }}</td>
                <td>{{ $a->merek }}</td>
                <td>{{ $a->lokasi }}</td>
                <td>
                    <a href="{{ route('alat.edit', $a->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('alat.destroy', $a->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
