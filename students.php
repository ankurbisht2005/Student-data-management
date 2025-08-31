<?php
require_once 'auth.php';
require_once 'db.php';

$search = trim($_GET['q'] ?? '');
if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE name LIKE ? OR student_id LIKE ? OR class LIKE ? OR roll_no LIKE ? ORDER BY id DESC");
    $like = "%$search%";
    $stmt->execute([$like, $like, $like, $like]);
} else {
    $stmt = $pdo->query("SELECT * FROM students ORDER BY id DESC");
}
$students = $stmt->fetchAll();
$flash = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Students</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<nav class="navbar">
  <div class="brand">🏫 School Management</div>
  <div class="navlinks">
    <a href="dashboard.php">Dashboard</a>
    <a href="add_student.php">Add student</a>
    <a href="logout.php">Logout</a>
  </div>
</nav>

<div class="container">
  <div class="card">
    <h2>Students</h2>
    <?php if ($flash): ?><div class="message success"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
    <form method="get" style="margin-bottom:12px; display:flex; gap:8px;">
      <input type="text" name="q" placeholder="Search by name, ID, class, roll no" value="<?= htmlspecialchars($search) ?>">
      <button class="btn" type="submit">Search</button>
      <a class="btn" href="students.php">Reset</a>
    </form>
    <div style="overflow:auto;">
      <table class="table  table-bordered table-striped ">
        <thead>
          <tr>
            <th>#</th>
            <th>Student ID</th>
            <th>Name</th>
            <th>Class</th>
            <th>Roll No</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($students as $s): ?>
            <tr>
              <td><?= (int)$s['id'] ?></td>
              <td><?= htmlspecialchars($s['student_id']) ?></td>
              <td><?= htmlspecialchars($s['name']) ?></td>
              <td><?= htmlspecialchars($s['class']) ?></td>
              <td><?= htmlspecialchars($s['roll_no']) ?></td>
              <td><?= htmlspecialchars($s['email']) ?></td>
              <td><?= htmlspecialchars($s['phone']) ?></td>
              <td class="actions">
                <a class="btn" href="edit_student.php?id=<?= (int)$s['id'] ?>">Edit</a>
                <a class="btn danger" href="delete_student.php?id=<?= (int)$s['id'] ?>" onclick="return confirm('Delete this student?');">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$students): ?>
            <tr><td colspan="8">No records found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<footer>© <?= date('Y') ?> School Management</footer>
</body>
</html>
