<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <?php include('css.php'); ?>

</head>
<?php
include('connection.php');
$data1 = "SELECT * FROM categories";
$categories = $connection->query($data1);
$data2 = "SELECT * FROM products";
$products = $connection->query($data2);
?>

<body>


    <?php include('header.php'); ?>

    <?php include('navbar.php'); ?>

    <!-- heading section start -->

    <section class="heading">
        <h3>our shop</h3>
        <p><a href="index.php">home</a> / <span>shop</span></p>
    </section>

    <!-- heading section end -->


    <!-- category section start -->

    <section class="category">
        <h1 class="title"> <span>our categories</span> <a href="category_create.php" class="btn title-btn">Add new category</a> </h1>

        <div class="box-container">
            <?php
            while (list($id, $name, $image) = mysqli_fetch_array($categories)) {
            ?>
                <a href="#" class="box">
                    <img src="pj_img/<?php echo $image ?>" alt="">
                    <h3><?php echo $name ?></h3>
                </a>
            <?php } ?>
        </div>
    </section>

    <!-- category section end -->


    <!-- products section start -->

    <section class="products">
        <h1 class="title"> <span>our products</span> <button onclick="window.location.href='product_create.php'" class="btn title-btn">Add new product</button></h1>

        <div class="box-container">
            <?php
            while (list($id, $name, $price, $image, $quantity) = mysqli_fetch_array($products)) {
            ?>
                <div class="box">
                    <div class="icons">
                        <a href="#" class="ri-shopping-cart-line"></a>
                        <a href="#" class="ri-heart-line"></a>
                        <a href="#" class="ri-eye-line"></a>
                    </div>
                    <div class="image">
                        <img src="pj_img/<?php echo $image ?>" alt="">
                    </div>
                    <div class="content">
                        <!-- fix me  -->
                        <div class="price">$<?php echo $price ?>.00</div>
                        <h3><?php echo $name ?></h3>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <span> (50) </span>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>

    <!-- products section end -->

    <?php include('footer.php'); ?>

    <?php include('js.php'); ?>

</body>

</html>