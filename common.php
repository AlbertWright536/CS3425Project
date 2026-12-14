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
        $statement = $dbh -> prepare ("UPDATE Employee " ."SET password_hash = :password, Must_reset_pw = 0 where username = :username");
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
            $statement = $dbh->prepare("SELECT product_id, name, description, price, stock_qty, image_link, category_name " . "FROM Product WHERE name = :name AND discontinued = 0");
            $statement->bindParam(":name", $name);   
        } else if ($category != NULL) {
            $statement = $dbh->prepare("SELECT product_id, name, description, price, stock_qty, image_link, category_name " . "FROM Product WHERE category_name = :category AND discontinued = 0");
            $statement->bindParam(":category", $category);
        } else {
            $statement = $dbh->prepare("SELECT product_id, name, description, price, stock_qty, image_link, category_name " . "FROM Product WHERE discontinued = 0");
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

function orderHistory($orderID) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT * FROM Orders NATURAL JOIN Contain NATURAL JOIN Product WHERE order_id = :order_id");
        $statement->bindParam(":order_id", $orderID);
        $result = $statement->execute();

        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);
        $dbh = null;
        return $rows;
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
//<<<<<<< HEAD
//=======

function updateProductStock($productID, $newStock, $employeeID, $customerID) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("UPDATE Product SET stock_qty = :newStock WHERE product_id = :product_id");
        $statement->bindParam(":newStock", $newStock);
        $statement->bindParam(":product_id", $productID);
        $result = $statement->execute();

        //if ($customerID == NULL) {
         //   $statement = $dbh->prepare("INSERT INTO ProductHistory (product_id, action_type, change_value, employee_id) VALUES (:product_id, 'Stock Update', :change_value, :employee_id)");
          //  $statement->bindParam(":product_id", $productID);
           // $statement->bindParam(":change_value", $newStock);
           // $statement->bindParam(":employee_id", $employeeID);
        //} else {
         //   $statement = $dbh->prepare("INSERT INTO ProductHistory (product_id, action_type, change_value, employee_id, customer_id) VALUES (:product_id, 'Sale', :change_value, :employee_id, :customer_id)");
          //  $statement->bindParam(":product_id", $productID);
           // $statement->bindParam(":change_value", $newStock);
            //$statement->bindParam(":employee_id", $employeeID);
           // $statement->bindParam(":customer_id", $customerID);
        //}
        $result = $statement->execute();
        
        $dbh = null;
        return 1;
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function updateProductPrice($productID, $newPrice, $employeeID) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("UPDATE Product SET price = :newPrice WHERE product_id = :product_id");
        $statement->bindParam(":newPrice", $newPrice);
        $statement->bindParam(":product_id", $productID);
        $result = $statement->execute();

        $statement = $dbh->prepare("INSERT INTO ProductHistory (product_id, action_type, change_value, employee_id) VALUES (:product_id, 'Price Update', :change_value, :employee_id)");
        $statement->bindParam(":product_id", $productID);
        $statement->bindParam(":change_value", $newPrice);
        $statement->bindParam(":employee_id", $employeeID);
        $result = $statement->execute();
        
        $dbh = null;
        return 1;
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function getCustomerID($username) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT customer_id FROM Customer WHERE username = :username");
        $statement->bindParam(":username", $username);
        $result = $statement->execute();

        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $dbh = null;
        return $row['customer_id'];
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}


function getEmployeeID($username) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT employee_id FROM Employee WHERE username = :username");
        $statement->bindParam(":username", $username);
        $result = $statement->execute();

        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $dbh = null;
        return $row['employee_id'];
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function getCustomerOrders($customerID) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT * FROM Orders NATURAL JOIN Contain NATURAL JOIN Product WHERE customer_id = :customer_id");
        $statement->bindParam(":customer_id", $customerID);
        $result = $statement->execute();

        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);
        $dbh = null;
        return $rows;
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
//<<<<<<< Updated upstream
//=======
//>>>>>>> c89571951f6ede70fb26aa4ee4a52bbb59d3e253
//>>>>>>> Stashed changes
?>