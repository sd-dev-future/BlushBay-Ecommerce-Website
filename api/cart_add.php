<?php
require_once '../includes/db.php';
require_once '../includes/json.php';

require_user();

$data = input_json();
$product_code = $data['product_id'] ?? '';
$quantity = max(1, intval($data['quantity'] ?? 1));
$user_id = $_SESSION['user_id'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT id FROM products WHERE product_code = ? AND is_active = 1"
);

mysqli_stmt_bind_param($stmt, 's', $product_code);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    echo json_encode([
        'success' => false,
        'message' => 'Product not found'
    ]);
    exit();
}

$product_id = $product['id'];
$cart_check = mysqli_query(
    $conn,
    "SELECT id, quantity FROM cart
     WHERE user_id = $user_id AND product_id = $product_id"
);

if ($cart_item = mysqli_fetch_assoc($cart_check)) {
    $new_quantity = $cart_item['quantity'] + $quantity;
    $cart_id = $cart_item['id'];

    mysqli_query(
        $conn,
        "UPDATE cart SET quantity = $new_quantity WHERE id = $cart_id"
    );
} else {
    mysqli_query(
        $conn,
        "INSERT INTO cart(user_id, product_id, quantity)
         VALUES($user_id, $product_id, $quantity)"
    );
}

echo json_encode([
    'success' => true,
    'message' => 'Added to cart'
]);
?>
