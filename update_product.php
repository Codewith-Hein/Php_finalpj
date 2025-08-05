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
    $id = $_GET['id'];
    $sql = "SELECT * FROM products WHERE id=$id";
    $result = $connection->query($sql);
    $product = mysqli_fetch_array($result);


    if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $price = $_POST['price'];
        $quantity = $_POST['quantity'];
        $description = $_POST['description'];
        $old_image = $product['image'];
        $new_image = $_FILES['image']['name'];

        if ($new_image) {
            $image = $new_image;
            if (file_exists('pj_img/' . $old_image)) {
                unlink('pj_img/' . $old_image);
            }
            move_uploaded_file($_FILES['image']['tmp_name'], 'pj_img/' . $image);
        } else {
            $image = $old_image;
        }


        $query = "UPDATE products SET name='$name',price='$price',image='$image',quantity='$quantity',description='$description' WHERE id=$id";

        $connection->query($query);
        header('location:shop.php');
    }






    ?>


    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Product Update Form</h3>

            <input type="text" placeholder="Enter your product name" name="name" value="<?php echo $product['name']; ?>" class="box" required>
            <input type="number" placeholder="Enter your price" name="price" value="<?php echo $product['price']; ?>" class="box" required>
            <input type="file" class="box" name="image" value="<?php echo $product['image']; ?>">
            <input type="number" placeholder="Enter your quantity" value="<?php echo $product['quantity']; ?>" name="quantity" class="box" required>

            <textarea class="box" name="description" placeholder="message" id=""><?php echo $product['description'] ?></textarea>
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>