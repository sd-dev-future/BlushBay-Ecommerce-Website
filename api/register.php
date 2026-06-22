<?php
require_once '../includes/db.php';
require_once '../includes/json.php';

$data = input_json();
$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$phone = trim($data['phone'] ?? '');
$password = $data['password'] ?? '';

if ($name === '' || $email === '' || $phone === '' || strlen($password) < 6) {
    echo json_encode([
        'success' => false,
        'message' => 'Fill all fields. Password must have at least 6 characters.'
    ]);
    exit();
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO users(name, email, password, phone, role)
     VALUES(?, ?, ?, ?, 'customer')"
);

mysqli_stmt_bind_param($stmt, 'ssss', $name, $email, $hashed_password, $phone);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        'success' => true,
        'message' => 'Registration successful. Please login.'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Email already registered or database error.'
    ]);
}
?>
