<?php
$conn = new PDO('mysql:host=localhost;dbname=bmms_db', 'root', '');
try {
    $conn->exec('ALTER TABLE users ADD COLUMN username VARCHAR(50) UNIQUE NULL AFTER email');
    $conn->exec('ALTER TABLE users MODIFY COLUMN email VARCHAR(100) NULL');
    echo "OK";
} catch(PDOException $e) {
    echo $e->getMessage();
}
