
<?php
header("Content-Type: application/json");
require_once __DIR__ . "/db.php";

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$course = trim($_POST["course"] ?? "");

if (!$id || $id < 1 || $name === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match("/^[0-9]{10}$/", $phone) || $course === "") {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Invalid student information."
    ]);
    exit;
}

$stmt = $conn->prepare(
    "UPDATE students
     SET name=?, email=?, phone=?, course=?
     WHERE id=?"
);

$stmt->bind_param("ssssi", $name, $email, $phone, $course, $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows === 0) {
        $check = $conn->prepare("SELECT id FROM students WHERE id=?");
        $check->bind_param("i", $id);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;
        $check->close();

        if (!$exists) {
            http_response_code(404);
            echo json_encode([
                "status" => "error",
                "message" => "Student not found."
            ]);
        } else {
            echo json_encode([
                "status" => "success",
                "message" => "Student details are already up to date."
            ]);
        }
    } else {
        echo json_encode([
            "status" => "success",
            "message" => "Student updated successfully!"
        ]);
    }
} else {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => $stmt->errno == 1062
            ? "This email already exists."
            : "Unable to update student."
    ]);
}

$stmt->close();
$conn->close();
?>
