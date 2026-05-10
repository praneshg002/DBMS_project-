<?php
include_once(__DIR__ . '/db.php');

mysqli_query($conn, "DELETE FROM branch");

header('Location: branches.php');
exit();
?>