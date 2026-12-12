<?php
    
    require_once "db.php";

    session_start();
    if (isset($_POST["login"])) {

        if (authenticate($_POST["username"], $_POST["password"]) == 1) {

            $_SESSION["username"] = $_POST["username"];
            
            header("Location: https://classdb.it.mtu.edu/~albertw/cust_main.php");
            exit;
        } else {
            echo "<p style='color:red'>";
            echo "incorrect username and password</p>";
        }
    }
    if (isset($_POST["create new account"])){
        if (createNewAccount($_POST["username"], $_POST["password"], $_POST["confirm password"], $_POST["First Name"], $_POST["Last Name"], $_POST["email"], $_POST["shipping address"]) == 1){
            echo "account created successfully";
        } else {
            echo "account creation unsuccessful";
        }
    }
    if (isset($_POST["change password"])) {
        if (changePassword($_POST["username"], $_POST["password"], $_POST["new password"], $_POST["confirm new password"]) == 1) {
            echo "password changed"
        } else {
            echo "unable to change password"
        }
    }
    
?>
<html>
    <body>
        <p>
            <form action="login.php" method ="post">
                username:
                <input type="text" name="username"> <br>
                password:
                <input type="password" name="password"><br>
                <input type="submit" name="login" value="login">
            </form>
            <form action="createNewAccount.php" method = "post">
                username:
                <input type="text" name="username"> <br>
                password:
                <input type="password" name="password"><br>
                <input type="password" name="confirm password"><br>
                <input type="text" name="First Name"><br>
                <input type="text" name="Last Name"><br>
                <input type="text" name="email"><br>
                <input type="text" name="shipping address"><br>
                <input type="submit" name="create new account" value ="create new account">
            </form>
            <form action="changePassword.php" method="post">
                username:
                <input type = "text" name ="username"><br>     
                password:
                <input type="password" name="password"><br>
                <input type="password" name="new password"><br>       
                <input type="password" name="confirm new password"><br>
                <input type="submit" name="change password" value="change password">  
        </p>    
    </body>
</html>