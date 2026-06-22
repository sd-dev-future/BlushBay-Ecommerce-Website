<?php
require_once '../includes/db.php';
require_once '../includes/json.php';

$data = input_json();
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

if ($email === '' || $password === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Please enter email and password'
    ]);
    exit();
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT id, name, password, role
     FROM users
     WHERE email = ?
     LIMIT 1"
);

mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['role'] = $user['role'];

    if ($user['role'] === 'admin') {
        $_SESSION['admin_id'] = $user['id'];

        echo json_encode([
            'success' => true,
            'message' => 'Admin login successful',
            'role' => 'admin',
            'redirect' => 'admin/admin_panel.php'
        ]);
        exit();
    }

    unset($_SESSION['admin_id']);

    echo json_encode([
        'success' => true,
        'message' => 'Login successful',
        'role' => 'customer',
        'redirect' => 'profile.html'
    ]);
    exit();
}

echo json_encode([
    'success' => false,
    'message' => 'Invalid email or password'
]);
?>
