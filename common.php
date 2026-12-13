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
        $statement = $dbh->prepare("SELECT * FROM Product_History WHERE product_id = :product_id");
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
?>