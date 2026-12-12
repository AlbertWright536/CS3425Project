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
        $statement = $dbh->prepare("SELECT count(*) FROM Customer " . "where username = :username and password = :password;");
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
        $statement = $dbh -> prepare ("SELECT count(*) FROM Customer" . "where username = :username");
        $statement -> bindParam("username", $user);
        $result = $statement -> execute();
        $test = $statement -> fetch();
        if ($test != 0) {
            return "Account already exists with this username";
        }
        $statement = $dbh -> prepare ("SELECT count(*) FROM Customer");
        $result = $statement -> execute();
        $count = $statement -> fetch();

        $statement = $dbh -> prepare ("INSERT INTO Customer (customer_id, username, password_hash, first_name, last_name, email, shipping_address)" . "VALUES (C:count, :username, :password, :firstName, :lastName, :email, :shipping")
        $statement -> bindParam("count", $count);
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
            return "Passwords do not match"
        }
        
        $hashed = hash('sha256', $oldPassword);
        $statement = $dbh -> prepare ("SELECT count(*) FROM Customer" . "where username = :username and password = :password");
        $statement -> bindParam("username", $user);
        $statement -> bindParam("password", $hashed);
        $result = $statement -> execute();
        $test = $statement -> fetch();
        if ($test != 1) {
            return "Incorrect Username or Password";
        }
        $hashNew = hash('sha256', $newPassword1);
        $statement = $dbh -> prepare ("UPDATE Customer SET password = :password" ."where username = :username");
        $statement -> bindParam("username", $user);
        $statement -> bindParam("password", $hashNew);
        return 1;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function transfer($from, $to, $amount, $user) {
    $dbh = null;

    try {
        if (!is_numeric($amount) || $amount <= 0){
            return "Amount must be a positive number";
        }
        
        if ($from === $to) {
            return "Source and destination accounts must be different";
        }

        $dbh = connectDB();
        $dbh -> beginTransaction();

        // check if there are enough balance in the from account
        $statement = $dbh -> prepare("select balance from lab8_accounts where account_no = :from and username = :username FOR UPDATE");
        $statement->bindParam(":from", $from);
        $statement -> bindParam(":username", $user);
        $statement -> execute();
        $row = $statement->fetch();

        // if the from account exists
        if ($row) {
            $currentBalance = $row[0];
            if ($currentBalance < $amount) {
                $dbh->rollBack();
                $dbh = null;
                return "Not enough balance in $from";
            }
        } else {
            $dbh->rollBack();
            $dbh = null;
            return "Account $from does not exist";
        }

        // withdraw the money from the source account
        $statement = $dbh->prepare("update lab8_accounts set balance = balance - :amount " ."where account_no = :from");

        //TODO: bind the parameter and execute the statement
        $statement -> bindParam(":amount", $amount);
        $statement -> bindParam(":from", $from);
        $statement -> execute();
        //find the rowcount that has been updated
        $rowCount = $statement->rowCount();
        if ($rowCount != 1) {
            $dbh->rollback();
            return "Something is not right because the total number of rows that will be affected is " . $rowCount;
        }
        //TODO: withdraw the money from the source account

        //TODO: find the rowcount that has been updated.

        //Deposit
        $statement = $dbh -> prepare("Update lab8_accounts Set balance = balance + :amount " . "Where account_no = :to");
        $statement -> bindParam(":amount", $amount);
        $statement -> bindParam(":to", $to);
        $statement -> execute();

        //find the rowcount that has been updated
        $rowCount = $statement->rowCount();
        if ($rowCount != 1) {
            $dbh->rollback();
            return "Something is not right because the total number of rows that will be affected is " . $rowCount;
        }

        // if it is not 1, then roll back the transaction and then return an error message
        // commit the transaction
        $dbh->commit();
        return "Money has been transfered successfully";
    } catch (Exception $e) {
        $dbh->rollBack();
        echo "Failed: " . $e->getMessage();
    }

}

/*function get_accounts($user) {
return [["A100", 500],["B100", 1000]];
}; */

/*function get_accounts($user)
{
//connect to database
//retrieve the data and display
    try {
        //TODO: replace ??? to connect to the database
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT account_no, balance FROM lab8_accounts where username = :username ");
        //TODO: replace ??? to bind the username parameter and execute the statement
        $statement-> bindParam(":username", $user);
        //$statement->???;
        $statement->execute();
        $result = $statement -> fetchAll();
        $dbh = null;
        return $result;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}; 
 */

?>  