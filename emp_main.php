<html>
<body>
<?php

require_once "db.php";
require_once "common.php";

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: https://classdb.it.mtu.edu/~albertw/loginCourseProject.php");
    exit;
}
if (($_POST["see_history"])) {
    if(isset($_POST["productID"])) {
        $productID = $_POST["productID"];
        $history = productHistory($productID);
        if (count($history) > 0) {
            echo "<table border='1'>";
            echo "<tr><th>Product ID</th><th>Change Date</th><th>Change Type</th><th>Changed By</th></tr>";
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





    See Product History<br>
    <br>
    <form action = "emp_main.php" method = "post">
        Product ID<br>
        <input type = "text" name = "productID">
        <input type = "submit" name = "submit" value = "see_history">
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
