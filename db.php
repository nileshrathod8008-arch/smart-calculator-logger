<?php

$host = "sql107.infinityfree.com";
$user = "if0_41977092";
$password = "Nilesh123rathod";
$database = "if0_41977092_calculator";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

?>