<?php
include("config.php");

$query = mysqli_query($conn, "SELECT * FROM irannews");
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>خبرگزاری من</title>
</head>
<body>

<h2>آخرین اخبار</h2>

<?php
while ($row = mysqli_fetch_assoc($query)) {
?>

    <div style="border: 1px solid #ccc; padding: 25px; margin-bottom: 100px;">

    <h3 style="font-size: 24px;">
        <a href="detail.php?id=<?php echo $row['ID']; ?>">
            <?php echo $row['Title']; ?>
        </a>
    </h3>

    <p style="font-size: 18px; line-height: 2;">
        <?php echo $row['NewsShort']; ?>
    </p>

    <img src="<?php echo $row['NewsPhoto']; ?>" width="250">

</div>

<?php
}
?>

</body>
</html>