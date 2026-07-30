<?php
// delete_topic.php
session_start(); // FR9
include 'connect.php'; // FR12

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $topic_id = $_POST['topic_id'];

    // Validate that topic_id is an integer
    if (!filter_var($topic_id, FILTER_VALIDATE_INT)) {
        echo "Invalid Topic ID.";
        exit;
    }

    $sql = "DELETE FROM topics WHERE topic_id = ?"; // FR13

    $stmt = $conn->prepare($sql); // FR12
    $stmt->bind_param("i", $topic_id); // FR12

    if ($stmt->execute()) {
        echo "Topic deleted successfully";
        header("location: index.php");
        exit;
    } else {
        echo "Error deleting topic: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}