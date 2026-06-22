<?php
require_once '../includes/db.php';
require_once '../includes/json.php';

require_user();

$user_id = $_SESSION['user_id'];

$user = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT id, name, email, phone, DATE(created_at) AS created_at
         FROM users
         WHERE id = $user_id"
    )
);

echo json_encode([
    'success' => true,
    'user' => $user
]);
?>
