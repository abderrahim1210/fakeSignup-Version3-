<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Of Users</title>
    <link rel="shortcut icon" href="images/921f63d7-2bb3-42ec-9a3b-249bbc69d7ab.png" type="image/x-icon">
    <link rel="stylesheet" href="bootstrap.min.css">
</head>
<style>
    body{margin: 0;font-weight: 700;background-color: gray;font-size: large;}
    h1{
        text-align: center;
        color: white;
        font-weight: bolder;
    }
</style>
<body>
    <div class="container mt-3 mb-3">
        <h1>List Of Users Of Safwa Medical Clinic🩺</h1>
        <table class="table table-bordered table-striped mt-3 mb-3">
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Created At</th>
            </tr>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']); ?></td>
                    <td><?= htmlspecialchars($row['username']); ?></td>
                    <td><?= htmlspecialchars($row['created_at']); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <script src="bootstrap.bundle.min.js"></script>
</body>

</html>