<?php
// get_entries.php

require 'database.php';

header('Content-Type: application/json');

try {
    $db = getDB();
    $stmt = $db->query("SELECT name, message, strftime('%Y-%m-%d %H:%M:%S', timestamp) as timestamp FROM guestbook ORDER BY timestamp DESC");
    $entries = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($entries);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
