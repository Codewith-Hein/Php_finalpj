<?php
include('connection.php');
error_reporting(1);


if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $image = $_FILES['image']['name'];
    $date = $_POST['date'];
    $description = $_POST['description'];
    $creator = "Admin";




    $query = "INSERT INTO Blogs(title,image,description,date,creator) VALUE ('$title','$image','$description','$date','$creator')";
    move_uploaded_file($_FILES['image']['tmp_name'], 'pj_img/' . $image);
    $connection->query($query);
    header('location:blog.php');
    exit();
}


?>















<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blogs Create</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Add Blogs Page</h3>

            <input type="text" placeholder="Title " name="title" class="box" required>

            <input type="file" name="image" class="box" required>
            <input type="date" name="date" class="box" id="">
            <textarea name="description" class="box" id=""></textarea>

            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>