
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
<?php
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
?>





    See Product History
    <br>
    <form action = "emp_main.php" method = "post">
        Product ID<br>
        <input type = "text" name = "productID">
        <input type = "submit" name = "see_history" value = "See History">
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
