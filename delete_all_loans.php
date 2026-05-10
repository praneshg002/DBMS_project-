<?php
include_once(__DIR__ . '/db.php');

mysqli_query($conn, "DELETE FROM loan");

header('Location: loans.php');
exit();
?>