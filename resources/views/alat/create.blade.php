<!doctype html>
<html>
<head>
    <title>Tambah Alat</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="container mt-5">
    <h3>Tambah Data Alat</h3>
    <form action="{{ route('alat.store') }}" method="POST">
        @csrf
        <input type="text" name="nama_alat" placeholder="Nama Alat" class="form-control mb-2" required>
        <input type="number" name="tahun" placeholder="Tahun (contoh: 2024)" class="form-control mb-2" required>
        <input type="text" name="merek" placeholder="Merek" class="form-control mb-2" required>
        <input type="text" name="lokasi" placeholder="Lokasi (maks 10 huruf)" class="form-control mb-2" maxlength="10" required>
        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('alat.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>
