<?php
header('Content-Type: application/json');
require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $height = !empty($_POST['height_cm']) ? floatval($_POST['height_cm']) : null;
    $gender = !empty($_POST['gender']) ? $_POST['gender'] : null;

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, email, password_hash, height_cm, gender) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssds", $username, $email, $password_hash, $height, $gender);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Account created successfully!"]);
    } else {
        if ($conn->errno === 1062) {
            echo json_encode(["status" => "error", "message" => "Username or email already exists."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Database error: ".$conn->error]);
        }
    }

    $stmt->close();
    $conn->close();
}
?>
