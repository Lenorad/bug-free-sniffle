<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Create</title>

    <?php include('css.php'); ?>
</head>
<?php
include('connection.php');
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $image = $_FILES['image']['name'];
    $data = "INSERT INTO categories(name, image) VALUES('$name', '$image')";
    $connection->query($data);
    move_uploaded_file($_FILES['image']['tmp_name'], "pj_img/".$image);
    header("location: shop.php");
}
?>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Category Create Form</h3>
            <input type="text" placeholder="Enter your product name" name="name" class="box" required>
            <input type="file" name="image" class="box" required>
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>