<?php
// add_entry.php

require 'database.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => 'An error occurred.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!empty($name) && !empty($message)) {
        try {
            $db = getDB();
            $stmt = $db->prepare("INSERT INTO guestbook (name, message) VALUES (:name, :message)");
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':message', $message);

            if ($stmt->execute()) {
                $response['success'] = true;
                $response['message'] = 'Entry added successfully!';
            } else {
                $response['message'] = 'Failed to add entry.';
            }
        } catch (PDOException $e) {
            // In a real app, log the error instead of echoing it.
            $response['message'] = 'Database error: ' . $e->getMessage();
        }
    } else {
        $response['message'] = 'Name and message are required.';
    }
} else {
    $response['message'] = 'Invalid request method.';
}

echo json_encode($response);
?>
