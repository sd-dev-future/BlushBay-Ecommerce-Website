<?php
require_once '../includes/db.php';
require_once '../includes/json.php';

require_user();

$user_id = $_SESSION['user_id'];
$orders = [];

$order_query = mysqli_query(
    $conn,
    "SELECT o.id, o.total, o.status, o.created_at,
            GROUP_CONCAT(CONCAT(p.name, ' x ', oi.quantity, ' (Rs.', oi.price, ')') SEPARATOR '<br>') AS items
     FROM orders o
     LEFT JOIN order_items oi ON o.id = oi.order_id
     LEFT JOIN products p ON oi.product_id = p.id
     WHERE o.user_id = $user_id
     GROUP BY o.id, o.total, o.status, o.created_at
     ORDER BY o.id DESC"
);

while ($row = mysqli_fetch_assoc($order_query)) {
    $orders[] = [
        'id' => $row['id'],
        'items' => $row['items'] ?? '',
        'total' => number_format((float)$row['total'], 2),
        'status' => $row['status'] === 'Completed' ? 'Order Complete' : 'Pending',
        'status_class' => $row['status'] === 'Completed' ? 'completed' : 'pending',
        'date' => $row['created_at']
    ];
}

echo json_encode([
    'success' => true,
    'orders' => $orders
]);
?>
