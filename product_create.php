<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Create</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

    <!-- register form start  -->

    <?php
    include('connection.php');
    error_reporting(1);

    if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $price = $_POST['price'];
        $image = $_FILES['image']['name'];
        $quantity = $_POST['quantity'];
        $description = $_POST['description'];


        $query = "INSERT INTO products(name,price,image,quantity,description)VALUE('$name','$price','$image','$quantity','$description')";
        move_uploaded_file($_FILES['image']['tmp_name'], 'pj_img/' . $image);
        $connection->query($query);
        header('location:shop.php');
    }






    ?>


    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Product Create Form</h3>

            <input type="text" placeholder="Enter your product name" name="name" class="box" required>
            <input type="number" placeholder="Enter your price" name="price" class="box" required>
            <input type="file" class="box" name="image" required>
            <input type="number" placeholder="Enter your quantity" name="quantity" class="box" required>

            <textarea style="width:300px; color:black; border-radius:10px;background:transparent;border:1px solid gray;resize:none;" name="description" placeholder="message" id=""></textarea>
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>