<?php
// index.php - Homepage for Student Management System
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Student Management System</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <header class="app-header">
    <h1>Student Management System</h1>
    <p class="subtitle">Manage student records using PHP + MySQL</p>
  </header>

  <nav class="nav">
    <a class="nav-link" href="index.php">Home</a>
    <a class="nav-link" href="add_student.php">Add Student</a>
    <a class="nav-link" href="view_students.php">View Students</a>
  </nav>

  <main class="container">
    <section class="card">
      <h2>Welcome</h2>
      <p>
        Use this system to add, view, edit, and delete student records.
        All data is stored in the MySQL database <strong>student_management</strong>.
      </p>
      <div class="grid">
        <a class="btn" href="add_student.php">Add Student</a>
        <a class="btn" href="view_students.php">View / Manage Students</a>
      </div>
    </section>

    <section class="card">
      <h2>Quick Tips</h2>
      <ul class="tips">
        <li>Student ID is used to identify records.</li>
        <li>USN, Email, Phone should be valid formats.</li>
        <li>After add/update/delete, you will see success/error messages.</li>
      </ul>
    </section>
  </main>

  <footer class="footer">
    <span>Beginner-friendly PHP + MySQL Student Management System</span>
  </footer>
</body>
</html>
