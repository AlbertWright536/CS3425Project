<?php
if (!isset($_SESSION["username"])) {
    header("Location: https://classdb.it.mtu.edu/~albertw/loginCourseProject.php");
    exit;
}
?>

<html>
<body>
    See Product History<br>
    <br>
    <form method = "post">
        Product ID<br>
        <input type = "text" name = "productID">
        <input type = "sumbit" name = "submit">
