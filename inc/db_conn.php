<?php
$servername = "localhost";
$username = "misuser";
$password = "missecret";
$dbname = "mis_db";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    // set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // If database not found, try connecting without dbname and creating it
    if ($e->getCode() == 1049) {
        try {
            $conn = new PDO("mysql:host=$servername", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $sql = "CREATE DATABASE IF NOT EXISTS $dbname";
            $conn->exec($sql);
            $conn->exec("USE $dbname");
        } catch (PDOException $e2) {
            echo "Connection failed: " . $e2->getMessage();
            exit;
        }
    } else {
        echo "Connection failed: " . $e->getMessage();
        exit;
    }
}
?>