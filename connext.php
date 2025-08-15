<?php
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "sport_zone";

try {
    $conn = new PDO(
        "mysql:host=$servername;dbname=$dbname;charset=utf8",
        $dbusername,
        $dbpassword
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    $conn = null;
}
