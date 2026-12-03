<?php
$host = "localhost";
$user = "root";
$password = "";                  // XAMPP default is empty
$database = "db_et4132_group1";  // create this in phpMyAdmin first

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    exit("Sorry, we are unable to connect to the database right now. Please try again later.");
}

?>