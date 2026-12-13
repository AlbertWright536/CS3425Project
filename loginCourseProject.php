<?php
    
    require_once "db.php";
    require_once "common.php";

    session_start();
    if (isset($_POST["login"])) {

        if (authenticate($_POST["username"], $_POST["password"]) == 1) {

            $_SESSION["username"] = $_POST["username"];
            $_SESSION["role"] = "customer";
            session_regenerate_id();

            header("Location: cust_main.php");
            exit;
        } else {
            echo "<p style='color:red'>";
            echo "incorrect username or password on login</p>";
        }
    }
    if (isset($_POST["create_new_account"])){
        if (createNewAccount($_POST["username"], $_POST["password"], $_POST["confirm_password"], $_POST["First_Name"], $_POST["Last_Name"], $_POST["email"], $_POST["shipping_address"]) == 1){
            echo "<p style='color:green'>";
            echo "account created successfully</p>";
        } else {
            echo "<p style='color:red'>";
            echo "account creation unsuccessful</p>";
        }
    }
    if (isset($_POST["change_password"])) {
        if (changePassword($_POST["username"], $_POST["password"], $_POST["new_password"], $_POST["confirm_new_password"]) == 1) {
            echo "<p style='color:green'>";
            echo "password changed</p>";
        } else {
            echo "<p style='color:red'>";
            echo "unable to change password</p>";
        }
    }
    if (isset($_POST["Employee_Login"])) {
        if(employeeAuthenticate($_POST["username"], $_POST["password"]) == 1) {
            $check = connectDB()->prepare("SELECT Must_reset_pw FROM Employee WHERE username = ?");
            $check->execute([$_POST["username"]]);
            if ($check->fetchColumn() == 1) {
                echo "<p style='color:red'>First login: set a new password using Employee Change Password below, then log in again.</p>";
            } else {
            $_SESSION["username"] = $_POST["username"];
            $_SESSION["role"] = "employee";
            session_regenerate_id();
            header("Location: emp_main.php");
            exit;
            }
        } else {
            echo "<p style='color:red'>";
            echo "incorrect username or password on employee login</p>";
        }
    }
    if (isset($_POST["employee_change_password"])) {
        if (employeeChangePassword($_POST["username"], $_POST["password"], $_POST["new_password"], $_POST["confirm_new_password"]) == 1) {
            echo "<p style='color:green'>";
            echo "password changed</p>";
        } else {
            echo "<p style='color:red'>";
            echo "unable to change password</p>";
        }
    }
    
?>
<html>
    <body>
        <div align="left">
            <form action="loginCourseProject.php" method ="post">
                Login <br>
                username:
                <input type="text" name="username" required> <br>
                password:
                <input type="password" name="password" required><br>
                <input type="submit" name="login" value="login">
            </form>
            <br>
            <br>
            <form action="loginCourseProject.php" method = "post">
                Create a New Account <br>
                username:
                <input type="text" name="username" required> <br>
                password:
                <input type="password" name="password" required><br>
                confirm password:
                <input type="password" name="confirm_password" required><br>
                First Name:
                <input type="text" name="First_Name" required><br>
                Last Name:
                <input type="text" name="Last_Name" required><br>
                Email:
                <input type="text" name="email" required><br>
                Shipping Address
                <input type="text" name="shipping_address" required><br>
                <input type="submit" name="create_new_account" value ="create_new_account">
            </form>
            <br>
            <br>
            <form action="loginCourseProject.php" method="post">
                Change Your Password <br>
                Username:
                <input type = "text" name ="username" required><br>     
                Original Password:
                <input type="password" name="password" required><br>
                New Password
                <input type="password" name="new_password" required><br>       
                Confirm New Password
                <input type="password" name="confirm_new_password" required><br>
                <input type="submit" name="change_password" value="change_password">  
            </form>
            <br>
            <br>
            <form action="loginCourseProject.php" method = "post">
                Employee Login <br>
                Username: 
                <input type = "text" name = "username" required> <br>
                Password: 
                <input type = "password" name = "password" required> <br>
                <input type = "submit" name = "Employee_Login" value = "Employee_Login">
            </form>
            <br>
            <br>
            <form action="loginCourseProject.php" method = "post">
                Employee Change Password <br>
                Username:
                <input type = "text" name ="username" required><br>     
                Original Password:
                <input type="password" name="password" required><br>
                New Password
                <input type="password" name="new_password" required><br>       
                Confirm New Password
                <input type="password" name="confirm_new_password" required><br>
                <input type="submit" name="employee_change_password" value="employee_change_password">
            </form>
        </div>    
    </body>
</html>