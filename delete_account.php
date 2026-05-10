<?php
include_once(__DIR__ . '/db.php');

if (!isset($_GET['id'])) {
    header('Location: accounts.php');
    exit();
}

$id = intval($_GET['id']);

mysqli_query($conn, "DELETE FROM account WHERE account_id='$id'");

header('Location: accounts.php');
exit();
?>