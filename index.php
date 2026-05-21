<?php
session_start();

if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Smart Calculator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-bar">
    <h2>Smart Calculator Logger System</h2>

    <div>
        Welcome,
        <?php echo $_SESSION['username']; ?>

        <a href="history.php" class="history-btn">History</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</div>

<div class="calculator-container">

    <input type="text" id="display" disabled>

    <div class="buttons">

        <button onclick="clearDisplay()">C</button>
        <button onclick="appendValue('/')">/</button>
        <button onclick="appendValue('*')">*</button>
        <button onclick="deleteLast()">⌫</button>

        <button onclick="appendValue('7')">7</button>
        <button onclick="appendValue('8')">8</button>
        <button onclick="appendValue('9')">9</button>
        <button onclick="appendValue('-')">-</button>

        <button onclick="appendValue('4')">4</button>
        <button onclick="appendValue('5')">5</button>
        <button onclick="appendValue('6')">6</button>
        <button onclick="appendValue('+')">+</button>

        <button onclick="appendValue('1')">1</button>
        <button onclick="appendValue('2')">2</button>
        <button onclick="appendValue('3')">3</button>
        <button onclick="calculate()">=</button>

        <button onclick="appendValue('0')">0</button>
        <button onclick="appendValue('.')">.</button>
        <button onclick="appendValue('%')">%</button>

    </div>
</div>

<script>
    const username = "<?php echo $_SESSION['username']; ?>";
</script>

<script src="script.js"></script>
</body>
</html>