
<?php
header("Content-Type: application/json");
require_once __DIR__ . "/db.php";

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$course = trim($_POST["course"] ?? "");

if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match("/^[0-9]{10}$/", $phone) || $course === "") {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Valid name and email are required."
    ]);
    exit;
}

$stmt = $conn->prepare(
    "INSERT INTO students (name, email, phone, course)
     VALUES (?, ?, ?, ?)"
);

$stmt->bind_param("ssss", $name, $email, $phone, $course);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Student added successfully!"
    ]);
} else {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => $stmt->errno == 1062
            ? "This email already exists."
            : "Unable to add student."
    ]);
}

$stmt->close();
$conn->close();
?>
