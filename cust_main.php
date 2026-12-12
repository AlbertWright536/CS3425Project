<?php
require_once "db.php";
require_once "common.php";

//session_start();

if (!isset($_SESSION["username"])) {
    
}

if (isset($_POST["logout"])) {
    session_unset();
    session_destroy();

    header("Location: login.php");
    exit;
}

echo "Welcome " . htmlspecialchars($_SESSION["username"]);

?>

<html>
<body>

    <form method="post">
        <p align="right">
            <input type="submit" value="logout" name="logout">
        </p>
    </form>

    <p>
        Welcome to our online store! <br>
    </p>

    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
        }
    </style>

    <table>
        <tr>
            <th>Account</th>
            <th>Balance</th>
        </tr>

        <?php
            foreach ($accounts as $row) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row[0]) . "</td>";
                echo "<td>" . htmlspecialchars($row[1]) . "</td>";
                echo "</tr>";
            }
        ?>

    <  /table>

</body>
</html>