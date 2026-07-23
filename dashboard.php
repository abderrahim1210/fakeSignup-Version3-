<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location:login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="shortcut icon" href="images/921f63d7-2bb3-42ec-9a3b-249bbc69d7ab.png" type="image/x-icon">
    <link rel="stylesheet" href="bootstrap.min.css">
</head>
<style>
    body{margin: 0;font-weight: 700;background-color:whitesmoke;font-size: large;text-align: center;}

    h1{
        font-weight: bolder;
    }
</style>
<body>
    <div class="container mt-3 mb-3">
        <h1>Welcome for you to Safwa Medical Clinic✨</h1>
        <p>Your informations</p>
        <div>
            <?php
            echo "Name : " . $_SESSION['username'] . "<br>";
            echo "Created At : " . $_SESSION['created_at'] . "<br>";
            echo "<a href='logout.php'>Log Out</a>"
            ?>
        </div>
    </div>

    <script src="bootstrap.bundle.min.js"></script>
</body>

</html>