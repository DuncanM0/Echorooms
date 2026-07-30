<?php
// delete_account.php
session_start(); // FR9
include 'connect.php'; // FR12

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];

    // Validate that user_id is an integer
    if (!filter_var($user_id, FILTER_VALIDATE_INT)) {
        echo "Invalid User ID.";
        exit;
    }

    $sql = "DELETE FROM users WHERE user_id = ?"; // FR13

    $stmt = $conn->prepare($sql); // FR12
    $stmt->bind_param("i", $user_id); // FR12

    if ($stmt->execute()) {
        session_destroy();
        header('Location: signup.php');
        exit;
    } else {
        echo "Error deleting Account: " . $stmt->error;
        header('Location: profile.php');

    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}