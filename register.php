<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");


if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}


require_once 'db_connect.php';


$data = json_decode(file_get_contents("php://input"), true);

if ($data) {
    $name = $data['name'];
    $email = $data['email'];
    
    $password = password_hash($data['password'], PASSWORD_DEFAULT); 
    $member_id = "MEM-" . time(); 

    
    $stmt = $conn->prepare("INSERT INTO users (member_id, name, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $member_id, $name, $email, $password);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Account created successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Email already registered or DB error."]);
    }
    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "No data received"]);
}

$conn->close();
?>