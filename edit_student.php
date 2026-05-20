<?php
// edit_student.php - Update student details

require_once "db_connect.php";

// Feedback
$success = isset($_GET["success"]) ? $_GET["success"] : "";
$error = isset($_GET["error"]) ? $_GET["error"] : "";

// Must have an id to edit
$student_id = isset($_GET["id"]) ? trim($_GET["id"]) : "";

if ($student_id === "") {
  header("Location: view_students.php?error=" . urlencode("Student ID is missing."));
  exit;
}

// Fetch existing student
$student = null;
$fetchSql = "SELECT student_id, name, usn, course, semester, phone_number, email
             FROM students
             WHERE student_id = ?";
$fetchStmt = mysqli_prepare($conn, $fetchSql);
mysqli_stmt_bind_param($fetchStmt, "i", $student_id);
mysqli_stmt_execute($fetchStmt);
$fetchResult = mysqli_stmt_get_result($fetchStmt);
$student = mysqli_fetch_assoc($fetchResult);
mysqli_stmt_close($fetchStmt);

if (!$student) {
  header("Location: view_students.php?error=" . urlencode("Student not found."));
  exit;
}

// Simple redirect helper
function redirect_with_message($type, $message) {
  header("Location: edit_student.php?id=" . urlencode($_GET["id"]) . "&" . $type . "=" . urlencode($message));
  exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Read fields
  $name = trim($_POST["name"] ?? "");
  $usn = trim($_POST["usn"] ?? "");
  $course = trim($_POST["course"] ?? "");
  $semester = trim($_POST["semester"] ?? "");
  $phone_number = trim($_POST["phone_number"] ?? "");
  $email = trim($_POST["email"] ?? "");

  // Validation
  if ($name === "" || $usn === "" || $course === "" || $semester === "" || $phone_number === "" || $email === "") {
    redirect_with_message("error", "All fields are required.");
  }

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirect_with_message("error", "Invalid email address.");
  }

  if (!preg_match("/^[0-9\\-\\+\\s]{7,20}$/", $phone_number)) {
    redirect_with_message("error", "Invalid phone number format.");
  }

  if (!preg_match("/^[0-9]{1,2}$/", $semester)) {
    redirect_with_message("error", "Semester must be a number.");
  }

  // Update query
  $sql = "UPDATE students
          SET name = ?, usn = ?, course = ?, semester = ?, phone_number = ?, email = ?
          WHERE student_id = ?";

  $stmt = mysqli_prepare($conn, $sql);
  if (!$stmt) {
    redirect_with_message("error", "Failed to prepare database statement.");
  }

  mysqli_stmt_bind_param(
    $stmt,
    "sssissi",
    $name,
    $usn,
    $course,
    $semester,
    $phone_number,
    $email,
    $student_id
  );

  // Note: binding types:
  // - name (s), usn (s), course (s), semester (i), phone_number (s), email (s), student_id (i)
  // Adjusted by format above; we'll cast semester to int for safety.
  // To keep code beginner-friendly, re-bind with correct casting:

  mysqli_stmt_close($stmt);

  // Re-prepare with correct types casting (simpler for beginners)
  $sql2 = "UPDATE students
           SET name = ?, usn = ?, course = ?, semester = ?, phone_number = ?, email = ?
           WHERE student_id = ?";

  $stmt2 = mysqli_prepare($conn, $sql2);
  mysqli_stmt_bind_param(
    $stmt2,
    "sssissi",
    $name,
    $usn,
    $course,
    $semester, // will be treated as i by bind_param due to 'i' in type string
    $phone_number,
    $email,
    $student_id
  );

  $ok = mysqli_stmt_execute($stmt2);
  if ($ok) {
    redirect_with_message("success", "Student updated successfully!");
  } else {
    redirect_with_message("error", "Error updating student. USN or Email might already exist.");
  }

  mysqli_stmt_close($stmt2);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit Student | Student Management System</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <header class="app-header">
    <h1>Student Management System</h1>
    <p class="subtitle">Edit Student</p>
  </header>

  <nav class="nav">
    <a class="nav-link" href="index.php">Home</a>
    <a class="nav-link" href="add_student.php">Add Student</a>
    <a class="nav-link" href="view_students.php">View Students</a>
  </nav>

  <main class="container">
    <section class="card">
      <h2>Edit Student Details</h2>

      <?php if ($success !== ""): ?>
        <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
      <?php endif; ?>

      <?php if ($error !== ""): ?>
        <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <form method="POST" action="edit_student.php?id=<?php echo urlencode($student_id); ?>" autocomplete="off">
        <div class="form-row">
          <div>
            <label>Student ID</label>
            <input type="text" value="<?php echo htmlspecialchars($student["student_id"]); ?>" disabled />
            <p class="small">Student ID cannot be changed.</p>
          </div>
          <div>
            <label>Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($student["name"]); ?>" required />
          </div>
        </div>

        <div class="form-row">
          <div>
            <label>USN</label>
            <input type="text" name="usn" value="<?php echo htmlspecialchars($student["usn"]); ?>" required />
          </div>
          <div>
            <label>Course</label>
            <input type="text" name="course" value="<?php echo htmlspecialchars($student["course"]); ?>" required />
          </div>
        </div>

        <div class="form-row">
          <div>
            <label>Semester</label>
            <input type="text" name="semester" value="<?php echo htmlspecialchars($student["semester"]); ?>" required />
          </div>
          <div>
            <label>Phone Number</label>
            <input type="tel" name="phone_number" value="<?php echo htmlspecialchars($student["phone_number"]); ?>" required />
          </div>
        </div>

        <div class="form-row">
          <div style="grid-column: 1 / -1;">
            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($student["email"]); ?>" required />
          </div>
        </div>

        <div class="grid" style="margin-top:14px;">
          <button class="btn" type="submit" style="border:none; cursor:pointer;">Update Student</button>
          <a class="btn secondary" href="view_students.php">Back to Students</a>
        </div>
      </form>
    </section>
  </main>

  <footer class="footer">
    <span>© Student Management System</span>
  </footer>
</body>
</html>
