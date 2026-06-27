<?php
require 'db_connect.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        echo json_encode(["error" => true, "message" => "Email and password are required"]);
        exit;
    }

    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            echo json_encode([
                "error" => false, 
                "message" => "Login successful",
                "user" => [
                    "id" => $row['id'],
                    "username" => $row['username'],
                    "email" => $email
                ]
            ]);
        } else {
            echo json_encode(["error" => true, "message" => "Invalid password"]);
        }
    } else {
        echo json_encode(["error" => true, "message" => "Email not found"]);
    }
} else {
    echo json_encode(["error" => true, "message" => "Invalid request method"]);
}
?>
