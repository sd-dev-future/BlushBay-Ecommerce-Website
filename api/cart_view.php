<?php
require_once '../includes/db.php';
require_once '../includes/json.php';

require_user();

$user_id = $_SESSION['user_id'];
$items = [];
$total = 0;

$sql = "SELECT c.id, p.name, p.image, p.price, c.quantity,
               (p.price * c.quantity) AS subtotal
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = $user_id";

$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $row['subtotal'] = number_format($row['subtotal'], 2, '.', '');
    $total += $row['price'] * $row['quantity'];
    $items[] = $row;
}

echo json_encode([
    'success' => true,
    'items' => $items,
    'total' => number_format($total, 2, '.', '')
]);
?>
