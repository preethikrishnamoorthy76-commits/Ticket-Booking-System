
<?php
$host = 'localhost';
$db = 'bhistory'; // your database name
$user = 'root';   // default for XAMPP
$pass = '';       // default password is empty in XAMPP

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
