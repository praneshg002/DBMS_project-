<?php
include_once(__DIR__ . '/db.php');

mysqli_query($conn, "DELETE FROM transaction");

header('Location: transactions.php');
exit();
?>