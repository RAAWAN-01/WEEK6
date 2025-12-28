<?php
include 'db.php';

// Get student ID from URL
$id = $_GET['id'] ?? null;

if (!$id) {
    die("No student ID provided.");
}

// Fetch student record
$stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute([':id' => $id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found.");
}

// Handle form submission
if (isset($_POST['update'])) {
    $sql = "UPDATE students SET name=:name, email=:email, course=:course WHERE id=:id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':name' => $_POST['name'],
        ':email' => $_POST['email'],
        ':course' => $_POST['course'],
        ':id' => $id
    ]);

    // Redirect back to index after update
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>
    <h2>Edit Student</h2>
    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required><br><br>

        <label>Course:</label>
        <input type="text" name="course" value="<?= htmlspecialchars($student['course']) ?>" required><br><br>

        <button type="submit" name="update">Update Student</button>
    </form>
</body>
</html>