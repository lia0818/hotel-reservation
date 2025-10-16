<?php
session_start();
require_once "User.php";

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $user = new User();
    $login = $user->login($email, $password);

    if ($login) {
        $_SESSION['user'] = $login; // simpan semua data user ke session
        
        // REDIRECT BERDASARKAN ROLE
        if ($login['role'] == 'admin') {
            header("Location: admin_dasboard.php");
        } else {
            header("Location: home.php");
        }
        exit;
    } else {
        $message = "Email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Hotel Reservation</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="card shadow p-4" style="width: 400px;">
    <h3 class="text-center mb-3">Login</h3>
    <?php if (!empty($message)): ?>
      <div class="alert alert-danger"><?php echo $message; ?></div>
    <?php endif; ?>
    <form method="POST">
      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-dark w-100">Login</button>
    </form>
    <p class="text-center mt-3">
      Belum punya akun? <a href="register.php">Daftar disini</a>
    </p>
    
    </div>
</div>

</body>
</html>