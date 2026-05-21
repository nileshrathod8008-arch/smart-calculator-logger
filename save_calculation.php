<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"));

$username = mysqli_real_escape_string($conn, $data->username);
$calculation = mysqli_real_escape_string($conn, $data->calculation);
$result = mysqli_real_escape_string($conn, $data->result);

$sql = "INSERT INTO calculations(username, calculation, result)
        VALUES('$username', '$calculation', '$result')";

if(mysqli_query($conn, $sql)) {
    echo "Saved Successfully";
} else {
    echo "Failed";
}
?>