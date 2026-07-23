<?php
include "db.php";
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Safwa Medical Clinic (Login V3)</title>
    <link rel="shortcut icon" href="images/921f63d7-2bb3-42ec-9a3b-249bbc69d7ab.png" type="image/x-icon">
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<style>
    body{margin: 0;font-weight: 700;background-color:thistle;font-size: large;}
</style>
<body>
    <?php
    $errLogName = $errLogPass = $message = "";
    $loginValid = $logName = $passLog = false;
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $name = $_POST['loginname'];
        $pass = $_POST['loginpass'];
        if (empty($name)) {
            $errLogName = "* Name is obligatory";
            $logName = false;
            $loginValid = false;
        } else {
            $errLogName = "";
            $logName = true;
            $loginValid = true;
        }
        if (empty($pass)) {
            $errLogPass = "* Password is oligatory";
            $passLog = false;
            $loginValid = false;
        } else {
            $hashed = password_hash($pass, PASSWORD_DEFAULT);
            if (password_verify($pass, $hashed) == false) {
                $errLogPass = "* Tape a correct password";
                $passLog = false;
                $loginValid = false;
            } else {
                $errLogPass = "";
                $passLog = true;
                $loginValid = true;
            }
        }
        $search = $conn->prepare("SELECT * FROM users WHERE username = :username AND password = :password");
        $search->bindValue(":username", "$name", PDO::PARAM_STR);
        $search->bindValue(":password", "$hashed", PDO::PARAM_STR);
        $search->execute();
        if ($loginValid == true) {
            if ($search->rowCount() > 0) {
                foreach ($rows as $row) {
                    $message = "User is exist";
                    $_SESSION["username"] = $row["username"];
                    $_SESSION["userpass"] = $row["password"];
                    $_SESSION["created_at"] = $row["created_at"];
                    header("Location:dashboard.php");
                    exit();
                }
            } else {
                $message = "User not exist <a href='registre.php'>Signup</a>";
            }
        }
    }
    ?>
    <div class="container mt-3 mb-3">
        <h1>Login Page For Safwa Medical Clinic <img src="images/921f63d7-2bb3-42ec-9a3b-249bbc69d7ab.png" width="40px" height="auto" style="border-radius: 50%;"></h1>
        <p>Welcome back ! tape your information for checking🩺</p>
        <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
            <div class="mt-2 mb-2">
                <label for="loginName" class="form-label">Name :</label>
                <input type="text" id="loginName" name="loginname" class="form-control" placeholder="Tape your name ..." value="<?php if ($logName == true) {
                                                                                                                echo htmlspecialchars($name);
                                                                                                            } ?>">
                <span><?php echo $errLogName; ?></span>
            </div>
            <div class="mt-2 mb-2">
                <label for="loginPass" class="form-label">Password :</label>
                <input type="password" id="loginPass" name="loginpass" class="form-control" placeholder="Tape your password ...">
                <span><?php echo $errLogPass; ?></span>
            </div>
            <div>
                <button type="submit" class="btn w-100 mt-2" id="submit">Send</button>
                <button type="reset" class="btn w-100 mt-2 mb-2" id="reset">Reset</button>
            </div>
            <span><?php echo $message; ?></span>
        </form>
    </div>

    <script src="bootstrap.bundle.min.js"></script>
</body>

</html>