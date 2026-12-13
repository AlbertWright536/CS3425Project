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
if(isset($_POST["login"])) {
    header("Location: loginCourseProject.php");
    exit;
}
if(isset($_POST["showOrders"])) {
    if (!isset($_SESSION["username"])) {
        echo "<p style='color:red'>";
        echo "You must be logged in to view your orders.</p>";
    } else {
        $customerID = getCustomerID($_SESSION["username"]);
        $orders = getCustomerOrders($customerID);
        if (count($orders) > 0) {
            echo "<table border='1'>";
            echo "<tr><th>Order ID</th><th>Product ID</th><th>Product Name</th><th>Quantity</th><th>Price</th><th>order_date</th><th>status</th><th>Total Cost</th></tr>";
            foreach ($orders as $row) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['order_id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['product_id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['quantity']) . "</td>";
                echo "<td>" . htmlspecialchars($row['price']) . "</td>";
                echo "<td>" . htmlspecialchars($row['order_date']) . "</td>";
                echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                echo "<td>" . htmlspecialchars($row['total_amount']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "No orders found for customer ID: " . htmlspecialchars($customerID);
        }
    }
}
?>

<html>
<body>
    <?php
    //if logged in, option to log out
    if (isset($_SESSION["username"])) {
        ?>
        <form method="post">
            <p align="right">
                <input type="submit" value="logout" name="logout">
            </p>
        </form>
    <?php
    } 
    ?>

    <?php
    // if not loggin in, option to log in 
    if (!isset($_SESSION["username"])) {
        ?>
        You are currently not logged in.

        <form method="post">
            <p align="right">
                <input type="submit" value="login" name="login">
            </p>
        </form>
    <?php
    }
    ?>

    <p>
        Welcome to our online store! <br>
        You'll find our inventory below<br>
    </p>
    <form action = "cust_main.php" method = "post">
        <input type = "text" name = "category" placeholder = "Enter category to filter by">
        <input type = "text" name = "name" placeholder = "Enter name to filter by">
        <input type = "submit" name = "filter" value = "Filter">
    </form>

    <form action = "cust_main.php" method = "post">
        <input type = "submit" name = "showOrders" value = "Show My Orders">
    </form>
<?php

    if (($_SESSION["role"] ?? "") === "customer") {
        echo "<p><a href='cart.php'>View cart</a> | <a href='orders.php'>My orders</a></p>";
    }

//<img src="$row[image_link]" alt = "Image Not Available" width="250">
    $products = filterProducts($_POST['category'] ?? null, $_POST['name'] ?? null);
    echo "<table border='1'>";
            echo "<tr><th>Product Name</th><th>Description</th><th>Price</th><th>Stock</th><th>Image</th><th>Category</th></tr>";
            foreach ($products as $row) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['description']) . "</td>";
                echo "<td>" . htmlspecialchars($row['price']) . "</td>";
                echo "<td>" . htmlspecialchars($row['stock_qty']) . "</td>";
                
                echo "<td>" . "<img src='" . htmlspecialchars($row['image_link']) . "' alt='Image Not Available' width='250'>" . "</td>";
                //echo "<td>" . htmlspecialchars($row['image_link']) . "</td>";
                
                echo "<td>" . htmlspecialchars($row['category_name']) . "</td>";
                if (($_SESSION["role"] ?? "") === "customer") {
                    echo "<td><form method='post' action='cart.php'>"
                       . "<input type='hidden' name='product_id' value='" . htmlspecialchars($row['product_id']) . "'>"
                       . "<input type='number' name='quantity' value='1' min='1'>"
                       . "<input type='submit' name='add' value='Add to Cart'></form></td>";
                }
                echo "</tr>";
            }
            echo "</table>";

?>

</body>
</html>