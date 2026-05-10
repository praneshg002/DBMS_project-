<?php
include_once(__DIR__ . '/db.php');

mysqli_query($conn, "DELETE FROM customer");

header('Location: customers.php');
exit();
?>