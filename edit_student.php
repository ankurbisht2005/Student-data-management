<?php
require_once 'auth.php';
require_once 'db.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    header("Location: students.php?msg=Student+not+found");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = trim($_POST['student_id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $class = trim($_POST['class'] ?? '');
    $roll_no = trim($_POST['roll_no'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($student_id && $name && $class && $roll_no && $email && $phone) {
        $stmt = $pdo->prepare("UPDATE students 
            SET student_id=?, name=?, class=?, roll_no=?, email=?, phone=?, updated_at=NOW() 
            WHERE id=?");
        $stmt->execute([$student_id, $name, $class, $roll_no, $email, $phone, $id]);

        // ✅ Redirect to dashboard with success message
        header("Location: dashboard.php?msg=Student+updated+successfully");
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
  <title>Edit Student</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<nav class="navbar">
  <div class="brand">🏫 School Management</div>
  <div class="navlinks">
    <a href="dashboard.php">Dashboard</a>
    <a href="students.php">Show students</a>
    <a href="logout.php">Logout</a>
  </div>
</nav>

<div class="container">
  <div class="card" style="max-width:640px;margin:0 auto;">
    <h2>Edit Student</h2>
    <?php if ($error): ?><div class="message error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post">
      <div class="form-group">
        <label>Student ID</label>
        <input type="text" name="student_id" value="<?= htmlspecialchars($student['student_id']) ?>" required>
      </div>
      <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>
      </div>
      <div class="form-group">
        <label>Class</label>
        <input type="text" name="class" value="<?= htmlspecialchars($student['class']) ?>" required>
      </div>
      <div class="form-group">
        <label>Roll No</label>
        <input type="text" name="roll_no" value="<?= htmlspecialchars($student['roll_no']) ?>" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>
      </div>
      <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($student['phone']) ?>" required>
      </div>
      <button class="btn primary" type="submit">Update</button>
      <a class="btn" href="students.php">Back</a>
    </form>
  </div>
</div>

<footer>© <?= date('Y') ?> School Management</footer>
</body>
</html>

