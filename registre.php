<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Safwa Medical Clinic</title>
    <link rel="shortcut icon" href="images/921f63d7-2bb3-42ec-9a3b-249bbc69d7ab.png" type="image/x-icon">
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<style>
    body{margin: 0;font-weight: 700;background-color: lightgrey;font-size: large;}
</style>
<body>
    <?php
    session_start();
    function text_input($data)
    {
        $data = trim($data);
        $data = stripcslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $errName = $errPass = "";
    $isValid = $nameValid = $passValid = false;
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $name = text_input($_POST['username']);
        $pass = text_input($_POST['userpass']);
        if (empty($name)) {
            $errName = "* Name is obligatory";
            $nameValid = false;
            $isValid = false;
        } else {
            $errName = "";
            $nameValid = true;
            $isValid = true;
        }
        if (empty($pass)) {
            $errPass = "* Password is obligatory";
            $passValid = false;
            $isValid = false;
        } else {
            $hashed = password_hash($pass, PASSWORD_DEFAULT);
            if (password_verify($pass, $hashed) == false) {
                $errPass = "* Tape a correct password";
                $passValid = false;
                $isValid = false;
            } else {
                $errPass = "";
                $passValid = true;
                $isValid = true;
            }
        }
    }
    if ($isValid == true) {
        $add = $conn->prepare("INSERT INTO users (username,password) VALUES (:username,:password)");
        $add->bindParam(":username", $name);
        $add->bindParam(":password", $hashed);
        $add->execute();
        header("Location:dashboard.php");
        exit();
    }
    ?>
    <div class="container mt-3 mb-3">
        <h1>Safwa Medical Clinic (Fake Signup Project V3) <img src="images/921f63d7-2bb3-42ec-9a3b-249bbc69d7ab.png" width="40px" height="auto" style="border-radius: 50%;"></h1>
        <p>Welcome to <strong><u>Safwa Medcial Clinic</u></strong> Tape your information for signing 🩺</p>
        <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
            <div class="mt-2 mb-2">
                <label for="userName" class="form-label">Name</label>
                <input type="text" id="userName" name="username" class="form-control" placeholder="Tape your name ..." value="<?php if ($nameValid == true) {
                                                                                                                echo htmlspecialchars($name);
                                                                                                            } ?>">
                <span>*<?php echo $errName; ?></span>
            </div>
            <div class="mt-2 mb-2">
                <label for="userPass" class="form-label">Password</label>
                <input type="password" id="userPass" name="userpass" class="form-control" placeholder="Tape your password ...">
                <span>*<?php echo $errPass; ?></span>
            </div>
            <div class="mt-2 mb-2">
                <button type="submit" class="btn w-100 mt-2" id="submit">Send</button>
                <button type="reset" class="btn w-100 mt-2 mb-2" id="reset">Reset</button>
            </div>
        </form>
    </div>

    <script src="bootstrap.bundle.min.js"></script>
</body>

</html>