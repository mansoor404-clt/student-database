<?php
// delete_student.php - Delete student record

require_once "db_connect.php";

// Feedback helper
function redirect_with_message($type, $message) {
  $encoded = urlencode($message);
  header("Location: view_students.php?" . $type . "=" . $encoded);
  exit;
}

// Need id
$student_id = isset($_GET["id"]) ? trim($_GET["id"]) : "";

if ($student_id === "") {
  redirect_with_message("error", "Student ID is missing.");
}

// Handle POST confirmation
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $sql = "DELETE FROM students WHERE student_id = ?";
  $stmt = mysqli_prepare($conn, $sql);

  if (!$stmt) {
    redirect_with_message("error", "Failed to prepare delete statement.");
  }

  mysqli_stmt_bind_param($stmt, "i", $student_id);
  $ok = mysqli_stmt_execute($stmt);

  if ($ok) {
    redirect_with_message("success", "Student deleted successfully!");
  } else {
    redirect_with_message("error", "Error deleting student.");
  }

  mysqli_stmt_close($stmt);
}

// If GET, show confirm page
$student = null;
$fetchSql = "SELECT student_id, name, usn, course, semester, phone_number, email
             FROM students WHERE student_id = ?";
$fetchStmt = mysqli_prepare($conn, $fetchSql);

mysqli_stmt_bind_param($fetchStmt, "i", $student_id);
mysqli_stmt_execute($fetchStmt);
$fetchResult = mysqli_stmt_get_result($fetchStmt);
$student = mysqli_fetch_assoc($fetchResult);
mysqli_stmt_close($fetchStmt);

if (!$student) {
  redirect_with_message("error", "Student not found.");
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Delete Student | Student Management System</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <header class="app-header">
    <h1>Student Management System</h1>
    <p class="subtitle">Delete Student</p>
  </header>

  <nav class="nav">
    <a class="nav-link" href="index.php">Home</a>
    <a class="nav-link" href="add_student.php">Add Student</a>
    <a class="nav-link" href="view_students.php">View Students</a>
  </nav>

  <main class="container">
    <section class="card">
      <h2>Confirm Delete</h2>
      <p class="small">
        This action will permanently remove the student record from the database.
      </p>

      <div class="alert error" style="margin-top:14px;">
        Are you sure you want to delete:
        <strong><?php echo htmlspecialchars($student["name"]); ?></strong> (USN: <?php echo htmlspecialchars($student["usn"]); ?>)?
      </div>

      <form method="POST" action="delete_student.php?id=<?php echo urlencode($student_id); ?>" style="margin-top:14px;">
        <div class="grid">
          <button class="btn" type="submit" style="background:#ef4444; border-color:#ef4444; border:none; cursor:pointer;">
            Yes, Delete
          </button>
          <a class="btn secondary" href="view_students.php">Cancel</a>
        </div>
      </form>
    </section>
  </main>

  <footer class="footer">
    <span>© Student Management System</span>
  </footer>
</body>
</html>
