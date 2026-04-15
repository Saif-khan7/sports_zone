<?php
$host = 'localhost';
$db   = 'sportzone';
$user = 'root';
$pass = ''; // Empty password for XAMPP default
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
     // If you want to test the connection, you can uncomment the line below:
     // echo "Connected successfully to SportZone";
} catch (\PDOException $e) {
     // In a production environment, you'd log this instead of echoing it
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>