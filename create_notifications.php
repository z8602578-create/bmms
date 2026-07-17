<?php
$conn = new PDO('mysql:host=localhost;dbname=bmms_db', 'root', '');
try {
    $conn->exec("CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        message VARCHAR(500) NOT NULL,
        type VARCHAR(50) DEFAULT 'general',
        is_read TINYINT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");
    echo "Notifications table ready!";
} catch(PDOException $e) {
    echo $e->getMessage();
}
