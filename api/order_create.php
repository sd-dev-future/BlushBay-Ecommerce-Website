<?php
require_once '../includes/db.php';
require_once '../includes/json.php';

require_user();

$user_id = $_SESSION['user_id'];
$items = [];
$total = 0;

$cart_query = mysqli_query(
    $conn,
    "SELECT c.product_id, c.quantity, p.price
     FROM cart c
     JOIN products p ON c.product_id = p.id
     WHERE c.user_id = $user_id"
);

while ($row = mysqli_fetch_assoc($cart_query)) {
    $items[] = $row;
    $total += $row['quantity'] * $row['price'];
}

if (count($items) === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Cart is empty'
    ]);
    exit();
}

mysqli_query(
    $conn,
    "INSERT INTO orders(user_id, total, status)
     VALUES($user_id, $total, 'Pending')"
);

$order_id = mysqli_insert_id($conn);

foreach ($items as $item) {
    $product_id = $item['product_id'];
    $quantity = $item['quantity'];
    $price = $item['price'];

    mysqli_query(
        $conn,
        "INSERT INTO order_items(order_id, product_id, quantity, price)
         VALUES($order_id, $product_id, $quantity, $price)"
    );
}

mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id");

echo json_encode([
    'success' => true,
    'message' => 'Order placed successfully. You can track it from your profile.'
]);
?>
