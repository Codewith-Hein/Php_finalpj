    <?php
    include("connection.php");
    error_reporting(1);
    $id = $_GET['id'];
    $query = "SELECT * FROM teams WHERE id=$id";
    $result = $connection->query($query);

    $team_detail = mysqli_fetch_assoc($result);


    ?>



    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <?php include('css.php'); ?>
    </head>

    <body>

        <center>
            <h1>Product Detail</h1>
        </center>

        <section class="about">

            <div class="image">
                <img src="image/<?php echo $team_detail['image']; ?>" alt="">
            </div>

            <div class="content">
                <span>Name : <?php echo $team_detail['name']; ?></span>
                <h3>Position :<?php echo $team_detail['position'] ?></h3>

                <a href="#" class="btn">read more</a>
            </div>

        </section>
    </body>

    </html>