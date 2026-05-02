<?php
$host = 'localhost';
$dbname = 'organizo';
$user = 'root';
$pass = '';

try {
    $connection = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected successfully";
} catch (PDOException $err) {
    echo "Connection failed: " . $err->getMessage();
}