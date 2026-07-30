<?php
// create_cat.php 
session_start(); // FR9
include 'header.php';
include 'connect.php'; // FR12

echo "<h2>Create Category</h2>";

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo "<form method='post' action=''> 
<h4>Category name: </h4>
<input type='text' name='cat_name' /> 
<br>
<h4>Category description:</h4>
<textarea name='cat_description'></textarea> 
<br><br>
<input type='submit' value='Add category' /> 
</form>";
} else {
    $cat_name = trim($_POST['cat_name']);
    $cat_description = trim($_POST['cat_description']);

    // Validate that cat_name and cat_description are not empty
    if (empty($cat_name) || empty($cat_description)) {
        echo 'Both category name and description are required.';
    } else {
        $sql = "INSERT INTO categories (cat_name, cat_description) VALUES (?, ?)"; // FR13
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'ss', $cat_name, $cat_description); // FR12
        $result = mysqli_stmt_execute($stmt); // FR12
        if (!$result) {
            echo 'Error: ' . mysqli_error($conn);
        } else {
            echo 'New category successfully added.';
        }
        mysqli_stmt_close($stmt);
    }
}

include 'footer.php';
?>