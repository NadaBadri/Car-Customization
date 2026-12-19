<?php
$db_host = 'localhost';
$db_user = 'root';  
$db_pass = '';      
$db_name = 'car_customization';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // For better error handling
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage()); // Connection failed
}
?>