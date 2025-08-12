<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Tambah Mahasiswa</h3>
    <form action="/mahasiswa/store" method="post">
        <input name="nim" class="form-control mb-2" placeholder="NIM" required>
        <input name="nama" class="form-control mb-2" placeholder="Nama" required>
        <input name="jurusan" class="form-control mb-2" placeholder="Jurusan" required>
        <button class="btn btn-success">Simpan</button>
        <a href="/mahasiswa" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
