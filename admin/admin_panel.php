<?php
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../login.html');
    exit();
}

function safe($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

if (isset($_GET['delete_user'])) {
    $id = intval($_GET['delete_user']);

    mysqli_query(
        $conn,
        "DELETE FROM users WHERE id = $id AND role = 'customer'"
    );

    header('Location: admin_panel.php');
    exit();
}

if (isset($_GET['complete_order'])) {
    $id = intval($_GET['complete_order']);

    mysqli_query(
        $conn,
        "UPDATE orders SET status = 'Completed' WHERE id = $id"
    );

    header('Location: admin_panel.php');
    exit();
}

$stats_users = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'customer'")
)['total'] ?? 0;

$stats_orders = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders")
)['total'] ?? 0;

$stats_sales = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COALESCE(SUM(total), 0) AS total FROM orders")
)['total'] ?? 0;

$users = mysqli_query(
    $conn,
    "SELECT id, name, email, phone, role, created_at
     FROM users
     WHERE role = 'customer'
     ORDER BY id DESC"
);

$orders = mysqli_query(
    $conn,
    "SELECT o.id, u.name, u.email, o.total, o.status, o.created_at,
            GROUP_CONCAT(CONCAT(p.name, ' x ', oi.quantity, ' (Rs.', oi.price, ')') SEPARATOR '<br>') AS items
     FROM orders o
     JOIN users u ON o.user_id = u.id
     LEFT JOIN order_items oi ON o.id = oi.order_id
     LEFT JOIN products p ON oi.product_id = p.id
     GROUP BY o.id, u.name, u.email, o.total, o.status, o.created_at
     ORDER BY o.id DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlushBay Admin Dashboard</title>
    <link rel="stylesheet" href="../blushbay.css">
</head>
<body>
    <section class="admin-page clean-admin">
        <div class="admin-topbar">
            <div>
                <p class="admin-label">Admin Panel</p>
                <h1>BlushBay Dashboard</h1>
                <p>View registered users, purchased orders, and total sales.</p>
            </div>

            <div class="admin-actions">
                <a class="btn secondary-btn" href="../blushbay.html">View Website</a>
                <a class="btn" href="admin_logout.php">Logout</a>
            </div>
        </div>

        <div class="dashboard-cards clean-cards">
            <div class="dashboard-card">
                <h3>Registered Users</h3>
                <strong><?php echo $stats_users; ?></strong>
            </div>

            <div class="dashboard-card">
                <h3>Purchased Orders</h3>
                <strong><?php echo $stats_orders; ?></strong>
            </div>

            <div class="dashboard-card">
                <h3>Total Sales</h3>
                <strong>Rs. <?php echo number_format((float)$stats_sales, 2); ?></strong>
            </div>
        </div>

        <div class="admin-section-card">
            <div class="section-heading-row">
                <div>
                    <h2>Registered Users</h2>
                    <p>All customer accounts created from the register page.</p>
                </div>
            </div>

            <div class="table-wrap neat-table-wrap">
                <table class="admin-table neat-admin-table">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Registered Date</th>
                        <th>Action</th>
                    </tr>

                    <?php while ($user = mysqli_fetch_assoc($users)) { ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo safe($user['name']); ?></td>
                            <td><?php echo safe($user['email']); ?></td>
                            <td><?php echo safe($user['phone']); ?></td>
                            <td><?php echo safe($user['created_at']); ?></td>
                            <td>
                                <a class="table-action danger" onclick="return confirm('Delete this user?')" href="?delete_user=<?php echo $user['id']; ?>">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
        </div>

        <div class="admin-section-card">
            <div class="section-heading-row">
                <div>
                    <h2>Purchased Orders</h2>
                    <p>Pending and completed customer purchases with total amount.</p>
                </div>
            </div>

            <div class="table-wrap neat-table-wrap">
                <table class="admin-table neat-admin-table order-table">
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Purchased Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>

                    <?php while ($order = mysqli_fetch_assoc($orders)) { ?>
                        <?php
                            $is_completed = $order['status'] === 'Completed';
                            $status_text = $is_completed ? 'Order Complete' : 'Pending';
                            $status_class = $is_completed ? 'completed' : 'pending';
                        ?>
                        <tr>
                            <td><?php echo $order['id']; ?></td>
                            <td><?php echo safe($order['name']); ?></td>
                            <td><?php echo safe($order['email']); ?></td>
                            <td><?php echo $order['items']; ?></td>
                            <td><strong>Rs. <?php echo number_format((float)$order['total'], 2); ?></strong></td>
                            <td><span class="status-pill <?php echo $status_class; ?>"><?php echo $status_text; ?></span></td>
                            <td><?php echo safe($order['created_at']); ?></td>
                            <td>
                                <?php if (!$is_completed) { ?>
                                    <a class="table-action" href="?complete_order=<?php echo $order['id']; ?>">Mark Complete</a>
                                <?php } else { ?>
                                    -
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
        </div>
    </section>
</body>
</html>
