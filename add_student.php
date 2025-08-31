<?php
require_once 'auth.php';
require_once 'db.php';

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = trim($_POST['student_id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $class = trim($_POST['class'] ?? '');
    $roll_no = trim($_POST['roll_no'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($student_id && $name && $class && $roll_no && $email && $phone) {
        $stmt = $pdo->prepare("INSERT INTO students (student_id, name, class, roll_no, email, phone) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$student_id, $name, $class, $roll_no, $email, $phone]);

        // ✅ Redirect to dashboard with success message
        header("Location: dashboard.php?msg=Student added successfully");
        exit;
    } else {
        $error = "All fields are required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add student</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<nav class="navbar">
  <div class="brand">🏫 School Management</div>
  <div class="navlinks">
    <a href="dashboard.php">Dashboard</a>
    <a href="logout.php">Logout</a>
  </div>
</nav>

<div class="container">
  <div class="card" style="max-width:640px;margin:0 auto;">
    <h2>Add student</h2>
    <?php if ($error): ?><div class="message error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post">
      <div class="form-group">
        <label>Student ID</label>
        <input type="text" name="student_id" required>
      </div>
      <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" required>
      </div>
      <div class="form-group">
        <label>Class</label>
        <input type="text" name="class" required>
      </div>
      <div class="form-group">
        <label>Roll No</label>
        <input type="text" name="roll_no" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required>
      </div>
      <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" required>
      </div>
      <button class="btn primary" type="submit">Save</button>
    </form>
  </div>
</div>

<footer>© <?= date('Y') ?> School Management</footer>
</body>
</html>
