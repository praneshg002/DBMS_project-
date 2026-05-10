<?php
include_once(__DIR__ . '/db.php');

if (!isset($_GET['id'])) {
    header('Location: creditcards.php');
    exit();
}

$id = intval($_GET['id']);

mysqli_query($conn, "DELETE FROM credit_card WHERE card_id='$id'");

header('Location: creditcards.php');
exit();
?>