<?php
require_once "db.php";
session_start();

if (($_SESSION["role"] ?? "") !== "customer") {
    header("Location: loginCourseProject.php");
    exit;
}

function getOrders($username) {
    $statement = connectDB()->prepare("SELECT o.order_id, o.order_date, o.status, o.total_amount FROM Orders o JOIN Customer c ON c.customer_id = o.customer_id WHERE c.username = ? ORDER BY o.order_date DESC");
    $statement->execute([$username]);
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

function getOrderItems($orderID) {
    $statement = connectDB()->prepare("SELECT t.product_id, p.name, t.price_at_order, t.quantity FROM Contain t JOIN Product p ON p.product_id = t.product_id WHERE t.order_id = ?");
    $statement->execute([$orderID]);
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

$orders = getOrders($_SESSION["username"]);
?>
<html>
<body>
    <p><a href="cust_main.php">Continue shopping</a> | <a href="cart.php">View cart</a></p>
    <h2>My orders</h2>
    <?php if (!$orders) { ?>
        <p>You have no orders yet.</p>
    <?php } ?>
    <?php foreach ($orders as $order) { ?>
        <h3>Order <?= htmlspecialchars($order["order_id"]) ?></h3>
        <p>
            Time: <?= htmlspecialchars($order["order_date"]) ?> |
            Status: <?= htmlspecialchars($order["status"]) ?> |
            Total: $<?= number_format($order["total_amount"], 2) ?>
        </p>
        <table border="1">
            <tr><th>Product ID</th><th>Product Name</th><th>Price at order</th><th>Quantity</th></tr>
            <?php foreach (getOrderItems($order["order_id"]) as $item) { ?>
                <tr>
                    <td><?= htmlspecialchars($item["product_id"]) ?></td>
                    <td><?= htmlspecialchars($item["name"]) ?></td>
                    <td><?= number_format($item["price_at_order"], 2) ?></td>
                    <td><?= (int)$item["quantity"] ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } ?>
</body>
</html>