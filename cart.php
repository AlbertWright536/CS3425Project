<?php
require_once "db.php";
session_start();

if (($_SESSION["role"] ?? "") !== "customer") {
    header("Location: loginCourseProject.php");
    exit;
}

function runSql($dbh, $sql, $params) {
    $statement = $dbh->prepare($sql);
    $statement->execute($params);
    return $statement;
}

$dbh = connectDB();
$cid = runSql($dbh, "SELECT customer_id FROM Customer WHERE username = ?", [$_SESSION["username"]])->fetchColumn();
$msg = "";

try {
    $pid = $_POST["product_id"] ?? "";
    $qty = (int)($_POST["quantity"] ?? 0);

    if (isset($_POST["add"]) && $qty > 0) {
        $update = runSql($dbh, "UPDATE in_cart SET quantity = quantity + ? WHERE customer_id = ? AND product_id = ?", [$qty, $cid, $pid]);
        if ($update->rowCount() == 0) {
            runSql($dbh, "INSERT INTO in_cart (customer_id, product_id, quantity) VALUES (?, ?, ?)", [$cid, $pid, $qty]);
        }
        $msg = "Added to your cart.";
    } elseif (isset($_POST["update"]) && $qty > 0) {
        runSql($dbh, "UPDATE in_cart SET quantity = ? WHERE customer_id = ? AND product_id = ?", [$qty, $cid, $pid]);
        $msg = "Quantity updated.";
    } elseif (isset($_POST["remove"])) {
        runSql($dbh, "DELETE FROM in_cart WHERE customer_id = ? AND product_id = ?", [$cid, $pid]);
        $msg = "Item removed.";
    } elseif (isset($_POST["checkout"])) {
        runSql($dbh, "CALL checkout(?, @oid, @bad)", [$cid])->closeCursor();
        $result = $dbh->query("SELECT @oid AS oid, @bad AS bad")->fetch(PDO::FETCH_ASSOC);
        if ($result["bad"] !== null) {
            $name = runSql($dbh, "SELECT name FROM Product WHERE product_id = ?", [$result["bad"]])->fetchColumn();
            $msg = "Not enough stock for $name. Update or remove it. No order was created.";
        } else {
            $msg = "Thank you! Your order number is " . $result["oid"];
        }
    }
} catch (PDOException $e) {
    $msg = "Error: " . $e->getMessage();
}

$items = runSql($dbh, "SELECT c.product_id, p.name, p.price, p.stock_qty, p.discontinued, c.quantity FROM in_cart c JOIN Product p ON p.product_id = c.product_id WHERE c.customer_id = ?", [$cid])->fetchAll(PDO::FETCH_ASSOC);
$total = 0;
?>
<html>
<body>
    <p><a href="cust_main.php">Continue shopping</a></p>
    <h2>Your shopping cart</h2>
    <p><?= htmlspecialchars($msg) ?></p>
    <table border="1">
        <tr><th>Product</th><th>Price</th><th>In stock</th><th>Quantity</th><th>Subtotal</th></tr>
        <?php foreach ($items as $item) {
            $subtotal = $item["price"] * $item["quantity"];
            $total += $subtotal; ?>
        <tr>
            <td><?= htmlspecialchars($item["name"]) ?><?= $item["discontinued"] ? " (unavailable)" : "" ?></td>
            <td><?= number_format($item["price"], 2) ?></td>
            <td><?= (int)$item["stock_qty"] ?></td>
            <td>
                <form method="post">
                    <input type="hidden" name="product_id" value="<?= htmlspecialchars($item["product_id"]) ?>">
                    <input type="number" name="quantity" min="1" value="<?= (int)$item["quantity"] ?>">
                    <input type="submit" name="update" value="Update">
                    <input type="submit" name="remove" value="Remove">
                </form>
            </td>
            <td><?= number_format($subtotal, 2) ?></td>
        </tr>
        <?php } ?>
    </table>
    <p>Total: $<?= number_format($total, 2) ?></p>
    <?php if ($items) { ?>
    <form method="post"><input type="submit" name="checkout" value="Check out"></form>
    <?php } ?>
</body>
</html>