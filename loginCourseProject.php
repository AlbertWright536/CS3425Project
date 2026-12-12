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
            echo "password changed";
        } else {
            echo "unable to change password";
        }
    }
    
?>
<html>
    <body>
        <p>
            <form action="loginCourseProject.php" method ="post">
                Login <br>
                username:
                <input type="text" name="username"> <br>
                password:
                <input type="password" name="password"><br>
                <input type="submit" name="login" value="login">
            </form>
            <br>
            <br>
            <form action="loginCourseProject.php" method = "post">
                Create a New Account <br>
                username:
                <input type="text" name="username"> <br>
                password:
                <input type="password" name="password"><br>
                confirm password:
                <input type="password" name="confirm password"><br>
                First Name:
                <input type="text" name="First Name"><br>
                Last Name:
                <input type="text" name="Last Name"><br>
                Email:
                <input type="text" name="email"><br>
                Shipping Address
                <input type="text" name="shipping address"><br>
                <input type="submit" name="create new account" value ="create new account">
            </form>
            <br>
            <br>
            <form action="loginCourseProject.php" method="post">
                Change Your Password <br>
                Username:
                <input type = "text" name ="username"><br>     
                Original Password:
                <input type="password" name="password"><br>
                New Password
                <input type="password" name="new password"><br>       
                Confirm New Password
                <input type="password" name="confirm new password"><br>
                <input type="submit" name="change password" value="change password">  
        </p>    
    </body>
</html>