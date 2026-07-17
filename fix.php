<?php
$host = 'localhost';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host={$host};dbname=bmms_db", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $hash = password_hash('password', PASSWORD_DEFAULT);
    $conn->exec("UPDATE users SET password = '{$hash}'");
    echo "Fixed";
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
