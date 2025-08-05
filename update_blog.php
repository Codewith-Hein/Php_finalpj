<?php include('connection.php');
error_reporting(E_ALL);

$id = $_GET['id'];
$image_url = $_GET['image'];
$query = "SELECT * FROM Blogs WHERE id=$id";
$result = $connection->query($query);
$blog = mysqli_fetch_array($result);





if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $date = $_POST['date'];
    $description = $_POST['description'];
    $new_image = $_FILES['image']['name'];
    $old_image = $image_url;
    if ($new_image) {
        $image = $new_image;
        if (file_exists('pj_img/' . $old_image)) {
            unlink('pj_img/' . $old_image);
        }
        move_uploaded_file($_FILES['image']['tmp_name'], 'pj_img/' . $image);
    } else {
        $image = $old_image;
    }

    $sql = "UPDATE Blogs SET title='$title',image='$image',date='$date',description='$description' WHERE id=$id";
    $result = $connection->query($sql);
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
    <title>blog update</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>



    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Team Member Add Zone</h3>

            <input type="text" placeholder="Title " value="<?php echo $blog['title'] ?>" name="title" class="box">

            <input type="file" name="image" value="<?php echo $image ?>" class="box">
            <input type="date" name="date" class="box" value="<?php echo $blog['date'] ?>" id="">
            <textarea name="description" class="box" id=""><?php echo $blog['description'] ?></textarea>

            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>


    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>