<?php
// connect.php 
$server = '127.0.0.1';
$username = 'root';
$password = '';
$database = 'echorooms';

$conn = mysqli_connect($server, $username, $password, $database); // FR13
if (!$conn) {
    die('Error: could not establish database connection: ' . mysqli_connect_error()); // FR12
}