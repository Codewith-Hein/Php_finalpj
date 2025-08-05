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
    // session_start();

    // if (!isset($_SESSION['username'])) {
    //     header('Location: login.php');
    //     exit();
    // }
    ?>

    <?php include('connection.php'); ?>

    <?php include('header.php'); ?>

    <?php include('navbar.php'); ?>

    <!-- heading section start -->

    <section class="heading">
        <h3>our shop</h3>
        <p><a href="index.php">home</a> / <span>about</span></p>
    </section>

    <!-- heading section end -->



    <!-- about section start -->


    <!-- about section end -->


    <!-- services section start -->
    <?php
    include("connection.php");
    error_reporting(1);

    $query = "SELECT * FROM services";
    $result = $connection->query($query);


    ?>

    <section class="services">

        <h1 class="title"> <span>our services</span> <a class="btn btn-primary" href="Service_create.php">Add Services</a></h1>

        <div class="box-container">

            <?php
            while ($service = mysqli_fetch_array($result)) { ?>
                <div class="box">
                    <img src="image/<?php echo $service['image']; ?>" alt="">
                    <h3><?php echo $service['name']; ?></h3>
                    <p><?php echo $service['description'] ?></p>
                    <a href="service_update.php?id=<?php echo $service['id']; ?>" class="btn">update</a>
                    <a href="service_delete.php?id=<?php echo $service['id'] ?>&image=<?php echo $service['image'] ?>" class="btn">delete</a>
                </div>
            <?php
            }



            ?>


            <!-- <div class="box">
                <img src="image/serv-2.png" alt="">
                <h3>product designing</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Possimus id necessitatibus atque quod dicta. Esse perferendis sit vel quam deleniti voluptate. Provident molestias quibusdam recusandae quas illum ratione natus hic.</p>
                <a href="#" class="btn">read more</a>
            </div>

            <div class="box">
                <img src="image/serv-3.png" alt="">
                <h3>24 / 7 support</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Possimus id necessitatibus atque quod dicta. Esse perferendis sit vel quam deleniti voluptate. Provident molestias quibusdam recusandae quas illum ratione natus hic.</p>
                <a href="#" class="btn">read more</a>
            </div> -->

        </div>

    </section>

    <!-- services section end -->






    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>