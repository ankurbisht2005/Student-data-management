<?php
session_start();
require_once 'db.php';

$error = isset($_GET['error']) ? $_GET['error'] : '';
$showLogin = isset($_GET['login']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user'] = ['id' => $user['id'], 'username' => $user['username']];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password";
        $showLogin = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>School Management</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<nav class="navbar">
  <div class="brand">🏫 School Management</div>
  <div class="navlinks">
    <a href="index.php">Home</a>
    <a href="#features">Features</a>
    <?php if (isset($_SESSION['user'])): ?>
      <a href="dashboard.php">Dashboard</a>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a class="btn primary" href="?login=1">Log In</a>
    <?php endif; ?>
  </div>
</nav>

<div class="container">
  <?php if ($showLogin): ?>
    <div class="card" style="max-width:480px;margin:0 auto;">
      <h2>Log in</h2>
      <?php if ($error): ?><div class="message error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
      <form method="post">
        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" required>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" required>
        </div>
        <button class="btn primary" type="submit">Log In</button>
      </form>
    </div>
  <?php else: ?>
    <section class="hero">
      <div class="card">
        <h1>Welcome to School Management</h1>
        <p>Track student records with an easy, clean interface.</p>
        <p><a class="btn primary" href="?login=1">Log In</a></p>
      </div>
      <img src="https://picsum.photos/seed/school/960/600" alt="School Image">
    </section>

    <section id="features" class="container">
      <div class="card">
        <h2>Features</h2>
        <ul>
          <li>Add, view, edit, and delete students</li>
          <li>Secure login with hashed passwords</li>
          <li>Responsive, simple UI</li>
        </ul>
      </div>
    </section>
  <?php endif; ?>
</div>

<footer>© <?= date('Y') ?> School Management</footer>
</body>
</html>
