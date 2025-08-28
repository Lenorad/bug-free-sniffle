<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <?php include('css.php'); ?>

</head>

<body>

    <?php
    include("connection.php");
    $data = "SELECT * FROM blogs";
    $rawdata = $connection->query($data);
    ?>

    <?php include('connection.php'); ?>

    <?php include('header.php'); ?>


    <?php include('navbar.php'); ?>

    <!-- heading section start -->

    <section class="heading">
        <h3>our shop</h3>
        <p><a href="index.php">home</a> / <span>blog</span></p>
    </section>

    <!-- heading section end -->

    <!-- blog section start -->

    <section class="blog">
        <h1 class="title"> <span>our blogs</span> <a href="#">view all >></a> </h1>

        <div class="box-container">
            <?php
            while (list($id, $title, $image, $description, $date, $creator) = mysqli_fetch_array($rawdata)) {
            ?>
                <div class="box">
                    <div class="image">
                        <img src="image/<?php echo $image ?>" alt="">
                    </div>
                    <div class="content">
                        <h3><?php echo $title ?></h3>
                        <p><?php echo $description ?></p>
                        <a href="#" class="btn">read more</a>
                        <div class="icons">
                            <a href="#"> <i class="fas fa-calendar"></i> <?php echo $date ?></a>
                            <a href="#"> <i class="fas fa-user"></i> by <?php echo $creator ?></a>
                        </div>
                    </div>
                </div>
            <?php } ?>

        </div>
    </section>

    <!-- blog section end -->



    <?php include('footer.php'); ?>

    <?php include('js.php'); ?>

</body>

</html>