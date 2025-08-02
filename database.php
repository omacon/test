<?php
// database.php

function getDB() {
    $db_path = __DIR__ . '/guestbook.db';
    try {
        $db = new PDO('sqlite:' . $db_path);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Create table if it doesn't exist
        $db->exec("CREATE TABLE IF NOT EXISTS guestbook (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            message TEXT NOT NULL,
            timestamp DATETIME DEFAULT CURRENT_TIMESTAMP
        )");

        return $db;
    } catch (PDOException $e) {
        // In a real application, you would log this error and show a user-friendly message.
        die("Database connection failed: " . $e->getMessage());
    }
}
?>
