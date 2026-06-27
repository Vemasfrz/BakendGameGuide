<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "gameguide_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(["error" => true, "message" => "Connection failed: " . $conn->connect_error]));
}
?>
