<?php
include_once(__DIR__ . '/db.php');

if (!isset($_GET['id'])) {
    header('Location: branches.php');
    exit();
}

$id = intval($_GET['id']);
mysqli_query($conn, "DELETE FROM branch WHERE branch_id='$id'");
header('Location: branches.php');
exit();
?> 