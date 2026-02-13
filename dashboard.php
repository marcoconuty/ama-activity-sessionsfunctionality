<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome to Dashboard Twen</h2>

<p>Hello, <b><?php echo $_SESSION['user']; ?></b> :PP </p>

<a href="logout.php">Logout</a>

</body>
</html>