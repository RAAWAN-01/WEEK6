<?php include 'db.php'; ?>

<?php
$id = $_GET['id'];
$sql = "DELETE FROM students WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);
echo "Student deleted successfully!";
?>