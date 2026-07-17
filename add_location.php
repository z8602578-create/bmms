<?php
$conn = new PDO('mysql:host=localhost;dbname=bmms_db', 'root', '');
try {
    $conn->exec("ALTER TABLE maintenance_requests ADD COLUMN location VARCHAR(255) NULL AFTER problem_details");
    echo "Done";
} catch(PDOException $e) {
    echo $e->getMessage();
}
