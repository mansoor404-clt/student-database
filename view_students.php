<?php
// view_students.php - View all students

require_once "db_connect.php";

// Feedback messages
$success = isset($_GET["success"]) ? $_GET["success"] : "";
$error = isset($_GET["error"]) ? $_GET["error"] : "";

// Fetch students
$sql = "SELECT student_id, name, usn, course, semester, phone_number, email
        FROM students
        ORDER BY semester ASC, name ASC";
$result = mysqli_query($conn, $sql);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>View Students | Student Management System</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <header class="app-header">
    <h1>Student Management System</h1>
    <p class="subtitle">View Student Records</p>
  </header>

  <nav class="nav">
    <a class="nav-link" href="index.php">Home</a>
    <a class="nav-link" href="add_student.php">Add Student</a>
    <a class="nav-link" href="view_students.php">View Students</a>
  </nav>

  <main class="container">
    <section class="card">
      <h2>Student Records</h2>

      <?php if ($success !== ""): ?>
        <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
      <?php endif; ?>

      <?php if ($error !== ""): ?>
        <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Student ID</th>
              <th>Name</th>
              <th>USN</th>
              <th>Course</th>
              <th>Semester</th>
              <th>Phone</th>
              <th>Email</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
              <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                  <td><?php echo htmlspecialchars($row["student_id"]); ?></td>
                  <td><?php echo htmlspecialchars($row["name"]); ?></td>
                  <td><?php echo htmlspecialchars($row["usn"]); ?></td>
                  <td><?php echo htmlspecialchars($row["course"]); ?></td>
                  <td><?php echo htmlspecialchars($row["semester"]); ?></td>
                  <td><?php echo htmlspecialchars($row["phone_number"]); ?></td>
                  <td><?php echo htmlspecialchars($row["email"]); ?></td>
                  <td class="actions">
                    <a class="btn secondary" style="padding:8px 12px;" href="edit_student.php?id=<?php echo urlencode($row["student_id"]); ?>">
                      Edit
                    </a>
                    <a class="btn secondary" style="padding:8px 12px;" href="delete_student.php?id=<?php echo urlencode($row["student_id"]); ?>">
                      Delete
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="8">No students found. Add a student first.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div class="grid" style="margin-top:14px;">
        <a class="btn" href="add_student.php">Add Student</a>
        <a class="btn secondary" href="index.php">Back to Home</a>
      </div>
    </section>
  </main>

  <footer class="footer">
    <span>© Student Management System</span>
  </footer>
</body>
</html>
