<?php
include("connection.php");
error_reporting(1);

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $image = $_FILES['image']['name'];
    $description = $_POST['description'];


    $query = "INSERT INTO services(name,image,description)VALUE('$name','$image','$description')";
    move_uploaded_file($_FILES['image']['tmp_name'], 'pj_img/' . $image);
    $connection->query($query);
    header('location:about.php');
}








?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Create</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Services Create Form</h3>

            <input type="text" placeholder="Enter your services name" name="name" class="box" required>

            <input type="file" name="image" class="box" required>
            <textarea class="box" name="description" placeholder="Description" id=""></textarea>
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>