<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "127.0.0.1";
$username = "xamp";
$password = "123";   // Change if needed
$database = "banking_management";

$conn = mysqli_connect($host, $username, $password, $database);
mysqli_set_charset($conn, "utf8mb4");
?>