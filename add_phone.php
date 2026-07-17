<?php
$conn = new PDO('mysql:host=localhost;dbname=bmms_db', 'root', '');
try {
    $conn->exec("ALTER TABLE users ADD COLUMN phone VARCHAR(20) NULL AFTER email");
    echo "Done";
} catch(PDOException $e) {
    echo $e->getMessage();
}
