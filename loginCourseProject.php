<?php
    
    require_once "db.php";

    session_start();
    if (isset($_POST["login"])) {

        if (authenticate($_POST["username"], $_POST["password"]) == 1) {

            $_SESSION["username"] = $_POST["username"];
            
            header("Location: https://classdb.it.mtu.edu/~albertw/mainCourseProject.php");
            exit;
        } else {
            echo "<p style='color:red'>";
            echo "incorrect username and password</p>";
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
                <input type="text" name="shipping_address"><br>
                <input type="submit" name="create new account" value ="create New Account">
            </form>
            <form action="changePassword.php" method="post">
                username:
                <input type = "text" name ="username"><br>     
                password:
                <input type="password" name="password"><br>
                <input type="password" name="new password"><br>       
                <input type="password" name="confirm new password"><br>  
        </p>    
    </body>
</html>