<?php
include_once(__DIR__ . '/db.php');

mysqli_query($conn, "DELETE FROM credit_card");

header('Location: creditcards.php');
exit();
?>