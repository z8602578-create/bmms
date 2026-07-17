<?php
$conn = new PDO('mysql:host=localhost;dbname=bmms_db', 'root', '');
$conn->exec("UPDATE users SET email = REPLACE(email, '@bmms.com', '@gmail.com')");
echo "Done";
