<?php
include("config.php");

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM irannews WHERE ID = $id");

$row = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>خبر کامل</title>
</head>

<body>

    <h2><?php echo $row['Title']; ?></h2>

    <?php
    $file = $row['NewsFull'];

    echo file_get_contents($file);
    ?>

    <br><br>

    <img src="<?php echo $row['NewsPhoto']; ?>" width="300">

    <br><br>

    <a href="index.php">بازگشت به صفحه اصلی</a>

</body>
</html>