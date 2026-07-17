<?php
$conn = new PDO('mysql:host=localhost;dbname=bmms_db', 'root', '');

// Fix existing Urdu notification messages to English
$updates = [
    // Admin notifications
    ["search" => "Naya maintenance request submit hua hai (Request #", "replace_pattern" => true],
    // Worker notifications  
    ["search" => "Aap ko naya task assign hua hai:", "replace_pattern" => true],
];

// Update admin notifications stored in Urdu
$stmt = $conn->query("SELECT id, message FROM notifications");
$all = $stmt->fetchAll(PDO::FETCH_ASSOC);

$count = 0;
foreach ($all as $row) {
    $msg = $row['message'];
    $newMsg = null;

    // Pattern: "📋 Naya maintenance request submit hua hai (Request #X) - details"
    if (preg_match('/Naya maintenance request submit hua hai \(Request #(\d+)\) - (.+)/u', $msg, $m)) {
        $newMsg = "📋 New maintenance request submitted (Request #{$m[1]}): {$m[2]}";
    }

    // Pattern: "🔧 Aap ko naya task assign hua hai: "details" (Request #X)"
    if (preg_match('/Aap ko naya task assign hua hai: "(.+)" \(Request #(\d+)\)/u', $msg, $m)) {
        $newMsg = "🔧 You have been assigned a new task: \"{$m[1]}\" (Request #{$m[2]})";
    }

    if ($newMsg) {
        $upd = $conn->prepare("UPDATE notifications SET message = :msg WHERE id = :id");
        $upd->execute(['msg' => $newMsg, 'id' => $row['id']]);
        $count++;
        echo "Fixed: " . htmlspecialchars($row['message']) . "<br>";
        echo "&nbsp;&nbsp;→ " . htmlspecialchars($newMsg) . "<br><br>";
    }
}

echo "<hr><b>Done! Fixed $count notification(s).</b>";
