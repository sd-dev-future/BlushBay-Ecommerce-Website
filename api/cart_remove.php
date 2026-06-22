<?php
require_once '../includes/db.php';
require_once '../includes/json.php';

require_user();

$data = input_json();
$cart_id = intval($data['cart_id'] ?? 0);
$user_id = $_SESSION['user_id'];

mysqli_query(
    $conn,
    "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id"
);

echo json_encode([
    'success' => true,
    'message' => 'Item removed'
]);
?>
