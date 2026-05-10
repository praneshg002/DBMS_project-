<?php
include_once(__DIR__ . '/db.php');

mysqli_query($conn, "DELETE FROM account");

header('Location: accounts.php');
exit();
?>