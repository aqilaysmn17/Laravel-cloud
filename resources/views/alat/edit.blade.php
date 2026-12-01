<!doctype html>
<html>
<head>
    <title>Edit Alat</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="container mt-5">
    <h3>Edit Data Alat</h3>
    <form action="{{ route('alat.update', $alat->id) }}" method="POST">
        @csrf @method('PUT')
        <input type="text" name="nama_alat" value="{{ $alat->nama_alat }}" class="form-control mb-2" required>
        <input type="number" name="tahun" value="{{ $alat->tahun }}" class="form-control mb-2" required>
        <input type="text" name="merek" value="{{ $alat->merek }}" class="form-control mb-2" required>
        <input type="text" name="lokasi" value="{{ $alat->lokasi }}" class="form-control mb-2" maxlength="10" required>
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('alat.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>
