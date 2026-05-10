<?php
include_once(__DIR__ . '/db.php');

if (!isset($_GET['id'])) {
    header('Location: loans.php');
    exit();
}

$id = intval($_GET['id']);

mysqli_query($conn, "DELETE FROM loan WHERE loan_id='$id'");

header('Location: loans.php');
exit();
?>