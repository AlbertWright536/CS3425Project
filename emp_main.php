
<?php

require_once "db.php";
require_once "common.php";

session_start();
if (isset($_POST["logout"])) {
    session_unset();
    session_destroy();

    header("Location: loginCourseProject.php");
    exit;
}

if (!isset($_SESSION["username"])) {
    header("Location: https://classdb.it.mtu.edu/~albertw/loginCourseProject.php");
    exit;
}

if (isset($_POST["see_history"])) {
    if(isset($_POST["productID"])) {
        $productID = $_POST["productID"];
        $history = productHistory($productID);
        if (count($history) > 0) {
            echo "<table border='1'>";
            echo "<tr><th>Change Time</th><th>Product ID</th><th>Action Type</th><th>old Price</th><th>new Price</th><th>old Stock</th><th>new Stock</th><th>Customer ID</th><th>Employee ID</th><th>Order ID</th></tr>";
            foreach ($history as $row) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['change_time']) . "</td>";
                echo "<td>" . htmlspecialchars($row['product_id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['action_type']) . "</td>";
                echo "<td>" . htmlspecialchars($row['old_price']) . "</td>";
                echo "<td>" . htmlspecialchars($row['new_price']) . "</td>";
                echo "<td>" . htmlspecialchars($row['old_stock']) . "</td>";
                echo "<td>" . htmlspecialchars($row['new_stock']) . "</td>";
                echo "<td>" . htmlspecialchars($row['customer_id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['employee_id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['order_id']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "No history found for product ID: " . htmlspecialchars($productID);
        }
    } else {
        echo "Please enter a product ID.";
    }
}

if (isset($_POST["see_order_history"])) {
    if(isset($_POST["orderID"])) {
        $orderID = $_POST["orderID"];
        $history = orderHistory($orderID);
        if (count($history) > 0) {
            echo "<table border='1'>";
            echo "<tr><th>Order ID</th><th>Product ID</th><th>Product Name</th><th>Quantity</th><th>Price</th><th>order_date</th><th>status</th><th>Total Cost</th><th>Customer ID</th></tr>";
            foreach ($history as $row) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['order_id']) . "</td>";         
                echo "<td>" . htmlspecialchars($row['product_id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['quantity']) . "</td>";
                echo "<td>" . htmlspecialchars($row['price_at_order']) . "</td>";
                echo "<td>" . htmlspecialchars($row['order_date']) . "</td>";
                echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                echo "<td>" . htmlspecialchars($row['total_amount']) . "</td>";
                echo "<td>" . htmlspecialchars($row['customer_id']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "No history found for order ID: " . htmlspecialchars($orderID);
        }
    } else {
        echo "Please enter an order ID.";
    }
}
//add isset for new stock and new price
if (isset($_POST["change_stock"])) {
    $productID = $_POST["productID"];
    $newStock = $_POST["newStock"];
    $dbh = connectDB();
    $statement = $dbh->prepare("SELECT employee_id FROM Employee WHERE username = :username");
    $statement->bindParam(":username", $_SESSION["username"]);
    $statement->execute();
    $employeeID = $statement->fetchColumn();
    updateProductStock($productID, $newStock, $employeeID, NULL);

    if (updateProductStock($productID, $newStock, $employeeID, NULL) == 1) {
        echo "<p style='color:green'>";
        echo "stock updated successfully</p>";
    } else {
        echo "<p style='color:red'>";
        echo "failed to update stock</p>";
    }
}

if (isset($_POST["change_price"])) {
    $productID = $_POST["productID"];
    $newPrice = $_POST["newPrice"];
    $dbh = connectDB();
    $statement = $dbh->prepare("SELECT employee_id FROM Employee WHERE username = :username");
    $statement->bindParam(":username", $_SESSION["username"]);
    $statement->execute();
    $employeeID = $statement->fetchColumn();
    updateProductPrice($productID, $newPrice, $employeeID);

    if (updateProductPrice($productID, $newPrice, $employeeID) == 1) {
        echo "<p style='color:green'>";
        echo "price updated successfully</p>";
    } else {
        echo "<p style='color:red'>";
        echo "failed to update price</p>";
    }
}

?>
<html>
<body>
    <form method="post">
        <p align="right">
            <input type="submit" value="logout" name="logout">
        </p>
    </form>

    <p>
        Employee Access Page<br>
    </p>
    See Product History
    <br>
    <form action = "emp_main.php" method = "post">
        Product ID<br>
        <input type = "text" name = "productID"><br>
        <input type = "submit" name = "see_history" value = "See Product History">
    </form>
    <br>

    See Order History
    <br>
    <form action = "emp_main.php" method = "post">
        Order ID<br>
        <input type = "text" name = "orderID"><br>
        <input type = "submit" name = "see_order_history" value = "See Order History">
    </form>
    <br>

    Change Product Stock
    <br>
    <form action = "emp_main.php" method = "post">
        Product ID<br>
        <input type = "text" name = "productID" required>
        New Stock Quantity<br>
        <input type = "text" name = "newStock" required><br>
        <input type = "submit" name = "change_stock" value = "Change Stock">
    </form>

    Change Product Price
    <br>
    <form action = "emp_main.php" method = "post">
        Product ID<br>
        <input type = "text" name = "productID" required>
        New Price<br>
        <input type = "text" name = "newPrice" required><br>
        <input type = "submit" name = "change_price" value = "Change Price">
    </form>
    <br>

<?php
if (($_SESSION["username"] ?? "") === "admin") {
    ?>
    <form action="emp_main.php" method ="post">
        Add New Employee <br>
        Username:
        <input type="text" name="username" required> <br>
        Password:
        <input type="password" name="password" required><br>
        Email:
        <input type="text" name="email" required><br>
        <input type="submit" name="Add_employee" value="Add Employee">
    </form>
    <?php
    if (isset($_POST["Add_employee"])) {
        if (addEmployee($_POST["username"], $_POST["password"], $_POST["email"]) == 1){
            echo "<p style='color:green'>";
            echo "employee added successfully</p>";
        } else {
            echo "<p style='color:red'>";
            echo "failed to add employee</p>";
        }
    }
}
?>
</body>
</html>
