<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Edit Mahasiswa</h3>
    <form action="/mahasiswa/update/<?= $mahasiswa['id'] ?>" method="post">
        <div class="form-group mb-2">
            <input type="text" name="nim" class="form-control" value="<?= esc($mahasiswa['nim']) ?>" required>
        </div>
        <div class="form-group mb-2">
            <input type="text" name="nama" class="form-control" value="<?= esc($mahasiswa['nama']) ?>" required>
        </div>
        <div class="form-group mb-3">
            <input type="text" name="jurusan" class="form-control" value="<?= esc($mahasiswa['jurusan']) ?>" required>
        </div>
        <button class="btn btn-success">Update</button>
        <a href="/mahasiswa" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
