<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="container mt-5 col-md-4">
    <h3 class="text-center mb-4">Login</h3>

    <?php if (session()->getFlashdata('error')): ?>
        <script>
            Swal.fire('Login Gagal', '<?= session()->getFlashdata('error') ?>', 'error');
        </script>
    <?php else: ?>
        <script>
            Swal.fire('Berhasil', '<?= session()->getFlashdata('success') ?>', 'success');
        </script>
    <?php endif ?>

    <form action="/login" method="post">
        <div class="form-group mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" required autofocus>
        </div>
        <div class="form-group mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <div class="d-grid">
            <button class="btn btn-primary">Login</button>
        </div>
        <p class="mt-3 text-center">Belum punya akun? <a href="/register">Register</a></p>
    </form>
</div>
</body>
</html>
