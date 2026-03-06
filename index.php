<?php

session_start();
require_once 'config/koneksi.php';

if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $mysqli->prepare("SELECT id, username, password FROM user WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $row = $res->fetch_assoc();
       
        if ($password === $row['password'] ) {
            $_SESSION['user'] = $row['username'];
            header('Location: dashboard.php');
            exit;
        } else {
            $err = 'Username atau password salah.';
        }
    } else {
        $err = 'Username atau password salah.';
    }
    $stmt->close();
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login - Museum Barang Antik</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-login">
  <div class="login-card">
    <h1>Museum Mini</h1>
    <?php if($err): ?><div class="alert"><?=$err?></div><?php endif; ?>
    <form method="post" action="">
      <label>Username</label>
      <input type="text" name="username" required>
      <label>Password</label>
      <input type="password" name="password" required>
      <button type="submit" class="btn">Login</button>
    </form>
  </div>
</body>
</html>
