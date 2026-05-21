<?php
session_start();
include 'db.php';

if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

$sql = "SELECT * FROM calculations
        WHERE username='$username'
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Calculation History</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="history-container">

    <h2>Calculation History</h2>

    <a href="index.php" class="back-btn">Back</a>

    <table>

        <tr>
            <th>ID</th>
            <th>Calculation</th>
            <th>Result</th>
            <th>Date & Time</th>
        </tr>

        <?php
        while($row = mysqli_fetch_assoc($result)) {
        ?>

        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['calculation']; ?></td>
            <td><?php echo $row['result']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
        </tr>

        <?php
        }
        ?>

    </table>
</div>

</body>
</html>