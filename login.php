<!DOCTYPE html>
<html>
<head>
<title>Mizu Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-4">
<h3 class="text-white">☁ Mizu</h3>
</nav>

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-5">
<div class="card shadow p-4">
<h4 class="text-center">Login</h4>

<form action="login_process.php" method="POST">
<input type="email" name="email" class="form-control mt-3" placeholder="Email" required>
<input type="password" name="password" class="form-control mt-3" placeholder="Password" required>
<button class="btn btn-primary w-100 mt-3">Login</button>
</form>

<p class="text-center mt-3">
Don't have an account? <a href="register.php">Register</a>
</p>
</div>
</div>
</div>
</div>
</body>
</html>