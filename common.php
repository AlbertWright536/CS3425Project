<?php
require_once "db.php";
function addEmployee($user, $passwd, $email) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $passwd); //Use PHP's hash function, same as sha2()
        
        $statement = $dbh->prepare("SELECT count(*) FROM Employee " . "where username = :username");
        $statement->bindParam(":username", $user);
        $statement->execute();
        if ($statement->fetchColumn() != 0) {
            return 0; // Employee already exists
        }

        $statement = $dbh->prepare("SELECT count(*) FROM Employee");
        $statement->execute();
        $employee_id = "E" . ($statement->fetchColumn() + 1);

        $statement = $dbh->prepare("INSERT INTO Employee (employee_id, username, password_hash, email, Must_reset_pw) " . "VALUES (:employee_id, :username, :password, :email, 1)");
        $statement->bindParam(":employee_id", $employee_id);
        $statement->bindParam(":username", $user);
        $statement->bindParam(":password", $hashed);
        $statement->bindParam(":email", $email);
        $result = $statement->execute();

        $row = $statement->fetch();
        $dbh = null;
        return 1;
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function productHistory($productID) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT * FROM ProductHistory WHERE product_id = :product_id");
        $statement->bindParam(":product_id", $productID);
        $result = $statement->execute();

        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);
        $dbh = null;
        return $rows;
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function employeeChangePassword($user, $oldPassword, $newPassword1, $newPassword2) {
    try {
        $dbh = connectDB();
        if ($newPassword1 != $newPassword2) {
            return "Passwords do not match";
        }
        
        $hashed = hash('sha256', $oldPassword);
        $statement = $dbh -> prepare ("SELECT count(*) FROM Employee " . "where username = :username and password_hash = :password");
        $statement -> bindParam("username", $user);
        $statement -> bindParam("password", $hashed);
        $result = $statement -> execute();
        $test = $statement -> fetchColumn();
        if ($test != 1) {
            return "Incorrect Username or Password";
        }
        $hashNew = hash('sha256', $newPassword1);
        $statement = $dbh -> prepare ("UPDATE Employee " ."SET password_hash = :password where username = :username");
        $statement -> bindParam("username", $user);
        $statement -> bindParam("password", $hashNew);
        $statement -> execute();
        return 1;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function filterProducts($category, $name) {
    try {
        $dbh = connectDB();
        if ($name != NULL) {
            $statement = $dbh->prepare("SELECT name, description, price, stock_qty, image_link, category_name " . "FROM Product WHERE name = :name");
            $statement->bindParam(":name", $name);   
        } else if ($category != NULL) {
            $statement = $dbh->prepare("SELECT name, description, price, stock_qty, image_link, category_name " . "FROM Product WHERE category_name = :category");
            $statement->bindParam(":category", $category);
        } else {
            $statement = $dbh->prepare("SELECT name, description, price, stock_qty, image_link, category_name " . "FROM Product");
        }
        $statement->execute();
        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);
        $dbh = null;
        return $rows;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
?>