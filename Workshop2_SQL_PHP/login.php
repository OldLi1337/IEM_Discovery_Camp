<?php
session_start();
include "dbconnect.php";
if (isset($_POST['submit'])) {
    if (empty($_POST['username']) || empty($_POST['password'])) {
        echo "All records to be filled in";
        echo "<br />" . "<a href='login.html'>Back to login</a>";
        exit;
    } else {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $password = md5($password);
        $query = 'select * from authorized_users '
            . "where name='$username' "
            . " and password='$password'";
        // echo "<br>" .$query. "<br>";
        $result = $dbcnx->query($query);
        if ($result->num_rows > 0) {
            // if they are in the database, register the username
            $_SESSION['valid_user'] = $username;
            $dbcnx->close();
            header("Location: index.php");
            exit;
        } else {
            echo "Invalid username or password.<br />";
            echo "<a href='login.html'>Back to login</a>";
        }
        $dbcnx->close();
    }

}
?>