<?php
include_once(__DIR__ . '/db.php');

if (!isset($_GET['id'])) {
    header('Location: transactions.php');
    exit();
}

$id = intval($_GET['id']);

mysqli_query($conn, "DELETE FROM `transaction` WHERE transaction_id='$id'");

header('Location: transactions.php');
exit();
?>