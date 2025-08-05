<?php
include('connection.php');
error_reporting(1);


if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $image = $_FILES['image']['name'];
    $position = $_POST['position'];




    $query = "INSERT INTO teams(name,image,position) VALUE ('$name','$image','$position')";
    move_uploaded_file($_FILES['image']['tmp_name'], 'pj_img/' . $image);
    $connection->query($query);
    header('location:team.php');
    exit();
}


?>















<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Member add</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Team Member Add Zone</h3>

            <input type="text" placeholder="Enter the name of team Member" name="name" class="box" required>

            <input type="file" name="image" class="box" required>
            <select name="position">
                <option value="" selected disabled>Selete Position</option>
                <option value="web dev">Web Developer</option>
                <option value="Software Dev">Software Developer</option>
                <option value="IT support">IT support</option>
                <option value="Pro Dev">Senior Developer</option>
            </select>
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>