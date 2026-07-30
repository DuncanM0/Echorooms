<?php
// delete_message.php
session_start(); // FR9
include 'connect.php'; // FR12

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $post_id = $_POST['post_id'];

    // Validate that post_id is an integer
    if (!filter_var($post_id, FILTER_VALIDATE_INT)) {
        echo "Invalid Post ID.";
        exit;
    }

    $sql = "DELETE FROM posts WHERE post_id = ?"; // FR13

    $stmt = $conn->prepare($sql); // FR12
    $stmt->bind_param("i", $post_id); // FR12

    if ($stmt->execute()) {
        echo "Post deleted successfully";
        header("location: index.php");
        exit;
    } else {
        echo "Error deleting post: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}