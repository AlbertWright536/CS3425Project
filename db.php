<?php
//return number of rows matching the given user and passwd.
function connectDB() {
    $config = parse_ini_file("/local/my_web_files/albertw/db.ini"); //TODO: Read note above
    $dbh = new PDO($config['dsn'], $config['username'], $config['password']);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $dbh;
}

function authenticate($user, $passwd) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $passwd); //Use PHP's hash function, same as sha2()
        $statement = $dbh->prepare("SELECT count(*) FROM Customer " . "where username = :username and password_hash = :password;");
        $statement->bindParam(":username", $user);
        $statement->bindParam(":password", $hashed);
        $result = $statement->execute();

        $row = $statement->fetch();
        $dbh = null;
        return $row[0];
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function createNewAccount($user, $passwd, $passwd2, $first_name, $last_name, $email, $shipping_address) {
    try {
        $dbh = connectDB();
        if ($passwd != $passwd2) {
            return "Passwords do not match";
        }
        $hashed = hash('sha256', $passwd);
        $statement = $dbh -> prepare ("SELECT count(*) FROM Customer " . "where username = :username");
        $statement -> bindParam("username", $user);
        $result = $statement -> execute();
        $test = $statement -> fetchColumn();
        if ($test != 0) {
            return "Account already exists with this username";
        }
        $statement = $dbh->prepare("SELECT count(*) FROM Customer");
        $statement->execute();
        $customerId = "C" . ($statement->fetchColumn() + 1);

        $statement = $dbh -> prepare ("INSERT INTO Customer (customer_id, username, password_hash, first_name, last_name, email, shipping_address)" . "VALUES (:customerId, :username, :password, :firstName, :lastName, :email, :shipping)");
        $statement -> bindParam("customerId", $customerId);
        $statement -> bindParam("username", $user);
        $statement -> bindParam("password", $hashed);
        $statement -> bindParam("firstName", $first_name);
        $statement -> bindParam("lastName", $last_name);
        $statement -> bindParam("email", $email);
        $statement -> bindParam("shipping", $shipping_address);
        $statement -> execute();
        return 1;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function changePassword($user, $oldPassword, $newPassword1, $newPassword2) {
    try {
        $dbh = connectDB();
        if ($newPassword1 != $newPassword2) {
            return "Passwords do not match";
        }
        
        $hashed = hash('sha256', $oldPassword);
        $statement = $dbh -> prepare ("SELECT count(*) FROM Customer " . "where username = :username and password_hash = :password");
        $statement -> bindParam("username", $user);
        $statement -> bindParam("password", $hashed);
        $result = $statement -> execute();
        $test = $statement -> fetchColumn();
        if ($test != 1) {
            return "Incorrect Username or Password";
        }
        $hashNew = hash('sha256', $newPassword1);
        $statement = $dbh -> prepare ("UPDATE Customer " ."SET password_hash = :password where username = :username");
        $statement -> bindParam("username", $user);
        $statement -> bindParam("password", $hashNew);
        $statement -> execute();
        return 1;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function employeeAuthenticate($user, $passwd) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $passwd); //Use PHP's hash function, same as sha2()
        $statement = $dbh->prepare("SELECT count(*) FROM Employee " . "where username = :username and password_hash = :password;");
        $statement->bindParam(":username", $user);
        $statement->bindParam(":password", $hashed);
        $result = $statement->execute();

        $row = $statement->fetch();
        $dbh = null;
        return $row[0];
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
?>  