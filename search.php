
<?php
header("Content-Type: application/json");
require_once __DIR__ . "/db.php";

$search = trim($_GET["search"] ?? "");
$keyword = "%" . $search . "%";

$stmt = $conn->prepare(
    "SELECT * FROM students
     WHERE name LIKE ?
        OR email LIKE ?
        OR phone LIKE ?
        OR course LIKE ?
     ORDER BY id DESC"
);

$stmt->bind_param(
    "ssss",
    $keyword,
    $keyword,
    $keyword,
    $keyword
);

$stmt->execute();
$result = $stmt->get_result();

$students = [];

while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

echo json_encode([
    "status" => "success",
    "students" => $students
]);

$stmt->close();
$conn->close();
?>
