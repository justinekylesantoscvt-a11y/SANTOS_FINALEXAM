<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "127.0.0.1";
$user = "root";
$password = "";      
$dbname = "dbms";


$dsn = "mysql:host={$host};port=3307;dbname={$dbname}"; 

try {
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
    $pdo->exec("SET time_zone = '+08:00';");

} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}

?>