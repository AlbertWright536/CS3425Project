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


</body>
</html>