<?php
include_once(__DIR__ . '/db.php');

$id = $_GET['id'];

// Delete in order to respect foreign key constraints
// First delete transactions for this customer's accounts
mysqli_query($conn, "DELETE t FROM transaction t 
                     INNER JOIN account a ON t.account_id = a.account_id 
                     WHERE a.customer_id='$id'");

// Delete accounts
mysqli_query($conn, "DELETE FROM account WHERE customer_id='$id'");

// Delete loans
mysqli_query($conn, "DELETE FROM loan WHERE customer_id='$id'");

// Delete credit cards
mysqli_query($conn, "DELETE FROM credit_card WHERE customer_id='$id'");

// Finally delete the customer
mysqli_query($conn, "DELETE FROM customer WHERE customer_id='$id'");

header("Location: customers.php");
exit();
?>