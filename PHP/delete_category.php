<?php
// delete_category.php
session_start(); // FR9
include 'connect.php'; // FR12

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cat_id = $_POST['cat_id'];

    // Validate that cat_id is an integer
    if (!filter_var($cat_id, FILTER_VALIDATE_INT)) {
        echo "Invalid Category ID.";
        exit;
    }

    $sql = "DELETE FROM categories WHERE cat_id = ?"; // FR13

    $stmt = $conn->prepare($sql); // FR12
    $stmt->bind_param("i", $cat_id); // FR12

    if ($stmt->execute()) {
        echo "Category deleted successfully";
        header("location: index.php");
        exit;
    } else {
        echo "Error deleting category: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}