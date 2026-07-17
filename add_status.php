<?php
$conn = new PDO('mysql:host=localhost;dbname=bmms_db', 'root', '');
try {
    $conn->exec("ALTER TABLE users ADD COLUMN status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'approved' AFTER role");
    // Existing users (admin, super_admin, workers) stay approved
    // New residents will be set to pending in registration
    echo "Done";
} catch(PDOException $e) {
    echo $e->getMessage();
}
