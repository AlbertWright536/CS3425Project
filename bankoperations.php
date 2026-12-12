<?php
require_once "db.php";
session_start();
if (!isset($_SESSION['username'])) {
header("LOCATION:login.php");

//I tried everything to get this to work, but for some reason beyond my understanding, or exhaustion levels allow, 
// I do not understand why the transfer isn't updating the bank account balance.
// I am sorry.
if (isset($_POST["confirm"])) {
            //TODO: assign the variables with the values of $_POST
            $from =$_SESSION['from'];
            $to =  $_SESSION['to'];
            $amount = $_SESSION['amount'];
            $user = $_SESSION['username'];
            $result = transfer($from, $to, $amount, $user);
            echo $result;
        }
exit;
}
function get_accounts($user)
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
        $statement -> execute();
        $result = $statement->fetchAll();

        $dbh = null;
        return $result;

    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function display_transfer_form($user) {
    ?>
    <form method = "post">
        From account:
        <input type="text" name="from" required> <br>
        To account:
        <input type="text" name="to" required><br>
        Amount:
        <input type="number" name="amount" step="0.01" required><br>
        <input type="submit" name="confirm" value="confirm"><br>
    </form>
    <?php
}
?>
