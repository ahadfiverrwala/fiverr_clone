<?php
$host = "localhost";
$dbname = "dbwhcpqhh1vrzu";
$username = "ux7p426rgegze";
$password = "d14cdc)L61_$";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
