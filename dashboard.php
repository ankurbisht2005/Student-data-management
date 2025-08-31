<?php
require_once 'auth.php';
require_once 'db.php';

// Fetch all students
$stmt = $pdo->query("SELECT * FROM students ORDER BY id DESC");
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - School Management</title>
  <link rel="stylesheet" href="assets/styles.css">
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f4f6f8;
      color: #333;
      display: flex;
      height: 100vh;
    }
    /* Sidebar */
    .sidebar {
      width: 220px;
      background: #2c3e50;
      color: #fff;
      display: flex;
      flex-direction: column;
      padding: 20px;
    }
    .sidebar h2 {
      text-align: center;
      margin-bottom: 20px;
      font-size: 20px;
    }
    .sidebar p {
      text-align: center;
      margin-bottom: 15px;
    }
    .sidebar a {
      color: #ecf0f1;
      padding: 12px;
      text-decoration: none;
      border-radius: 6px;
      margin-bottom: 8px;
      display: block;
      transition: background 0.3s;
    }
    .sidebar a:hover {
      background: #34495e;
    }

    /* Main */
    .main {
      flex: 1;
      padding: 20px;
      overflow-y: auto;
    }
    .welcome h1 {
      margin: 0 0 10px;
    }

    /* Cards */
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }
    .card {
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      text-align: center;
      transition: transform 0.2s;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .card h3 {
      margin: 10px 0;
    }
    a.btn {
      display: inline-block;
      padding: 8px 14px;
      border-radius: 6px;
      text-decoration: none;
      color: #fff;
      background: #3498db;
      transition: background 0.3s;
      font-size: 14px;
    }
    a.btn:hover {
      background: #2980b9;
    }
    .btn.orange {
      background: #e67e22;
    }
    .btn.orange:hover {
      background: #d35400;
    }

    /* Table */
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 12px 15px;
      border-bottom: 1px solid #ddd;
      text-align: left;
    }
    th {
      background: #3498db;
      color: #fff;
    }
    tr:hover {
      background: #f1f1f1;
    }

    footer {
      text-align: center;
      margin-top: 20px;
      padding: 10px;
      font-size: 14px;
      color: #777;
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h2>🏫 School</h2>
  <p>Hello <?= htmlspecialchars($_SESSION['user']['username']) ?> 👋</p>
  <a href="dashboard.php">📊 Dashboard</a>
  <a href="add_student.php">➕ Add Student</a>
  
  <a href="logout.php">🚪 Logout</a>
</div>

<!-- Main Content -->
<div class="main">
  <div class="welcome">
    <h1>Dashboard Overview</h1>
    <p>Quick access to important actions</p>
  </div>

  <!-- Overview Cards -->
  <div class="grid">
    <div class="card">
      <h3>➕ New Registration</h3>
      <p>Add a new student to the system.</p>
      <a class="btn orange" href="add_student.php">Add Student</a>
    </div>
  
    <div class="card">
      <h3>🚪 Logout</h3>
      <p>End your session safely.</p>
      <a class="btn" href="logout.php">Logout</a>
    </div>
  </div>

  <!-- Student List -->
  <h2>📋 All Students</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Student ID</th>
      <th>Name</th>
      <th>Class</th>
      <th>Roll No</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Actions</th>
    </tr>
    <?php if ($students): ?>
      <?php foreach ($students as $stu): ?>
        <tr>
          <td><?= htmlspecialchars($stu['id']) ?></td>
          <td><?= htmlspecialchars($stu['student_id']) ?></td>
          <td><?= htmlspecialchars($stu['name']) ?></td>
          <td><?= htmlspecialchars($stu['class']) ?></td>
          <td><?= htmlspecialchars($stu['roll_no']) ?></td>
          <td><?= htmlspecialchars($stu['email']) ?></td>
          <td><?= htmlspecialchars($stu['phone']) ?></td>
          <td>
            <a class="btn orange" href="edit_student.php?id=<?= $stu['id'] ?>">Edit</a>
            <a class="btn" href="delete_student.php?id=<?= $stu['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td colspan="8">No students found.</td></tr>
    <?php endif; ?>
  </table>

  <footer>© <?= date('Y') ?> School Management</footer>
</div>

</body>
</html>
