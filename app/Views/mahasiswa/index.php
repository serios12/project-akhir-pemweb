<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="container mt-5">
    <h3>Data Mahasiswa</h3>
    <?php if (session()->getFlashdata('success')): ?>
        <script>
            Swal.fire('Berhasil', '<?= session()->getFlashdata('success') ?>', 'success');
        </script>
    <?php endif ?>
    <a href="/mahasiswa/create" class="btn btn-primary mb-3">Tambah Mahasiswa</a>
    <a href="/logout" class="btn btn-danger mb-3 float-end">Logout</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>NIM</th><th>Nama</th><th>Jurusan</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($mahasiswa as $m): ?>
            <tr>
                <td><?= esc($m['nim']) ?></td>
                <td><?= esc($m['nama']) ?></td>
                <td><?= esc($m['jurusan']) ?></td>
                <td>
                    <a href="/mahasiswa/edit/<?= $m['id'] ?>" class="btn btn-warning btn-edit">Edit</a>
                    <a href="/mahasiswa/delete/<?= $m['id'] ?>" class="btn btn-danger btn-delete">Hapus</a>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>

<script>
$('.btn-delete').on('click', function(e) {
    e.preventDefault();
    const href = $(this).attr('href');
    Swal.fire({
        title: 'Yakin?',
        text: "Data tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, hapus!'
    }).then((result) => {
        if (result.isConfirmed) {
            document.location.href = href;
        }
    });
});
</script>
</body>
</html>
