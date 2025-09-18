<?php
$host = 'localhost';
$username = 'root';
$password = '';
$db_name = 'student_info';

$conn = mysqli_connect($host, $username, $password, $db_name);
if (!$conn) {
    die('Failed to connect to the database: ' . mysqli_connect_error());
}

?>