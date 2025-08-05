<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php include('css.php'); ?>
</head>

<body>
    <?php
    include("connection.php");
    error_reporting(1);
    $id = $_GET['id'];

    $query = "SELECT * FROM products WHERE id=$id";
    $result = $connection->query($query);
    $product_detail = mysqli_fetch_array($result);


    ?>

    <center>
        <h1>Product Detail</h1>
    </center>

    <section class="about">

        <div class="image">
            <img src="image/<?php echo $product_detail['image']; ?>" alt="">
        </div>

        <div class="content">
            <span>Name : <?php echo $product_detail['name']; ?></span>
            <h3>Price is: $<?php echo $product_detail['price'] ?></h3>
            <p><?php echo $product_detail['quantity']; ?></p>
            <p><?php echo $product_detail['description']; ?></p>
            <a href="#" class="btn">read more</a>
        </div>

    </section>
</body>

</html>