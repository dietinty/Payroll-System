<?php
try {
    $conn = new mysqli("localhost", "root", "", "payroll_system");
    $pdo = new PDO('mysql:host=localhost;dbname=payroll_system', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error connecting to the database" . $e->getMessage());
}
?>