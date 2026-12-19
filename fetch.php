
<?php
header("Content-Type: application/json");
require_once __DIR__ . "/db.php";

$sql = "SELECT * FROM students ORDER BY id DESC";
$result = $conn->query($sql);

$students = [];

while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

echo json_encode([
    "status" => "success",
    "students" => $students
]);

$conn->close();
?>
