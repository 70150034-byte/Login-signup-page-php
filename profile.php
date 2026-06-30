<?php
session_start();

if (!isset($_SESSION['customer_name'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>This is profile Page</h1>
    <h1>Successful Login</h1>
    <h1><?php echo "Welcome ".$_SESSION['customer_name'];?></h1>
</body>
</html>