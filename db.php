<?php
$servername = "localhost";
$username = "root";
$password = "";
try {
    $conn = new PDO("mysql:host=$servername;dbname=login_system", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error in " . $e->getMessage();
}
$stmt = $conn -> query("SELECT * FROM users");
$rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);
