<?php
// edit_admin.php
session_start(); // FR9
include 'connect.php'; // FR12

$hardcoded_password = "1234"; 

if (isset($_SESSION['signed_in']) && $_SESSION['signed_in'] === true) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $input_password = trim($_POST['password']); 

		
        if ($input_password === "rick") {
            header("location: https://www.youtube.com/watch?v=dQw4w9WgXcQ");
            exit();
        }

        if ($hardcoded_password === $input_password) {
            $_SESSION['user_level'] = true; 

            $sql = "UPDATE users SET user_level = 1 WHERE user_id = ?"; // FR13
            $stmt = $conn->prepare($sql); // FR12
            if ($stmt === false) {
                die('Prepare failed: ' . htmlspecialchars($conn->error));
            }
            $stmt->bind_param("i", $_SESSION['user_id']); // FR12
            $stmt->execute(); // FR12
            $stmt->close();

            header("location: profile.php");
            exit();
        } else {
            $_SESSION['user_level'] = false; 

            $sql = "UPDATE users SET user_level = 0 WHERE user_id = ?"; // FR13
            $stmt = $conn->prepare($sql); // FR12
            if ($stmt === false) {
                die('Prepare failed: ' . htmlspecialchars($conn->error));
            }
            $stmt->bind_param("i", $_SESSION['user_id']); // FR12
            $stmt->execute(); // FR12
            $stmt->close();

            header("location: profile.php");
            exit();
        }
    }
}