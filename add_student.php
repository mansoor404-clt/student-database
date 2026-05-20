<?php
// add_student.php - Add student record

require_once "db_connect.php";

// Initialize feedback
$success = "";
$error = "";

// Helper function to redirect with message
function redirect_with_message($type, $message) {
  $encoded = urlencode($message);
  header("Location: add_student.php?" . $type . "=" . $encoded);
  exit;
}

// Read query feedback (after redirect)
if (isset($_GET["success"])) $success = $_GET["success"];
if (isset($_GET["error"])) $error = $_GET["error"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Basic form validation
  $student_id = trim($_POST["student_id"] ?? "");
  $name = trim($_POST["name"] ?? "");
  $usn = trim($_POST["usn"] ?? "");
  $course = trim($_POST["course"] ?? "");
  $semester = trim($_POST["semester"] ?? "");
  $phone_number = trim($_POST["phone_number"] ?? "");
  $email = trim($_POST["email"] ?? "");

  if ($student_id === "" || $name === "" || $usn === "" || $course === "" || $semester === "" || $phone_number === "" || $email === "") {
    redirect_with_message("error", "All fields are required.");
  }

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirect_with_message("error", "Invalid email address.");
  }

  // Simple validation for phone: allow digits and common separators
  if (!preg_match("/^[0-9\\-\\+\\s]{7,20}$/", $phone_number)) {
    redirect_with_message("error", "Invalid phone number format.");
  }

  // Validate semester numeric (beginner-friendly: allow 1-10)
  if (!preg_match("/^[0-9]{1,2}$/", $semester)) {
    redirect_with_message("error", "Semester must be a number.");
  }

  // Insert query using prepared statement
  $sql = "INSERT INTO students (student_id, name, usn, course, semester, phone_number, email)
          VALUES (?, ?, ?, ?, ?, ?, ?)";

  $stmt = mysqli_prepare($conn, $sql);
  if (!$stmt) {
    redirect_with_message("error", "Failed to prepare database statement.");
  }

  mysqli_stmt_bind_param($stmt, "issssis", $student_id, $name, $usn, $course, $semester, $phone_number, $email);

  $ok = mysqli_stmt_execute($stmt);
  if ($ok) {
    redirect_with_message("success", "Student added successfully!");
  } else {
    // Common issue: duplicate USN/email if constraints exist
    redirect_with_message("error", "Error adding student. USN or Email might already exist.");
  }

  mysqli_stmt_close($stmt);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Add Student | Student Management System</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <header class="app-header">
    <h1>Student Management System</h1>
    <p class="subtitle">Add Student</p>
  </header>

  <nav class="nav">
    <a class="nav-link" href="index.php">Home</a>
    <a class="nav-link" href="add_student.php">Add Student</a>
    <a class="nav-link" href="view_students.php">View Students</a>
  </nav>

  <main class="container">
    <section class="card">
      <h2>Add New Student</h2>

      <?php if ($success !== ""): ?>
        <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
      <?php endif; ?>

      <?php if ($error !== ""): ?>
        <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <form method="POST" action="add_student.php" autocomplete="off">
        <div class="form-row">
          <div>
            <label>Student ID</label>
            <input type="text" name="student_id" required />
          </div>
          <div>
            <label>Name</label>
            <input type="text" name="name" required />
          </div>
        </div>

        <div class="form-row">
          <div>
            <label>USN</label>
            <input type="text" name="usn" required />
          </div>
          <div>
            <label>Course</label>
            <input type="text" name="course" required />
          </div>
        </div>

        <div class="form-row">
          <div>
            <label>Semester</label>
            <input type="text" name="semester" required />
          </div>
          <div>
            <label>Phone Number</label>
            <input type="tel" name="phone_number" required />
          </div>
        </div>

        <div class="form-row">
          <div style="grid-column: 1 / -1;">
            <label>Email</label>
            <input type="email" name="email" required />
          </div>
        </div>

        <div class="grid">
          <button class="btn" type="submit" style="border:none; cursor:pointer;">Add Student</button>
          <a class="btn secondary" href="view_students.php">Back to Students</a>
        </div>

        <p class="small" style="margin-top:14px;">
          Tip: Email and USN should be unique (enforced by table constraints).
        </p>
      </form>
    </section>
  </main>

  <footer class="footer">
    <span>© Student Management System</span>
  </footer>
</body>
</html>
