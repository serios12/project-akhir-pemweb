<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Register</h3>
    <form action="/register" method="post">
        <input name="username" class="form-control mb-2" placeholder="Username" required>
        <input name="email" class="form-control mb-2" placeholder="Email" required>
        <input name="password" type="password" class="form-control mb-2" placeholder="Password" required>
        <button class="btn btn-success">Register</button>
        <a href="/login" class="btn btn-link">Sudah punya akun?</a>
    </form>
</div>
</body>
</html>
