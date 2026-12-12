<?php
require_once "db.php";
require_once "bankoperations.php";

//session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST["logout"])) {
    session_unset();
    session_destroy();

    header("Location: login.php");
    exit;
}

echo "Welcome " . htmlspecialchars($_SESSION["username"]);

if (isset($_POST["Accounts"])) {
    $accounts = get_accounts($_SESSION["username"]);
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
        Welcome to our online minibank! <br>
        We can help you transfer money or display your accounts. <br>
        What would you like to do? Please click one of the buttons.
    </p>

    <form method="post">
        <input type="submit" name="Transfer" value="Transfer">
        <input type="submit" name="Accounts" value="Accounts">
    </form>

    <?php
    if (isset($_POST["Accounts"])) {
    ?>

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

        </table>

    <?php
    }
    ?>

</body>
</html>
<?php
    if (isset($_POST["Transfer"])) {
        $transfer = display_transfer_form($_SESSION["username"]);
    }
?>