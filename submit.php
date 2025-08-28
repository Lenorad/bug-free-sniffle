<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit</title>
    <?php include('css.php'); ?>
</head>

<?php
include "connection.php";
$name = $_POST['name'];
$phone = $_POST['number'];
$email = $_POST['email'];
$message = $_POST['message'];
$data = "INSERT INTO clients(name, phone, email, message) VALUES('$name', '$phone', '$email', '$message')";
$connection->query($data);
header("location: contact.php");
?>

<body>

</body>
</html>
