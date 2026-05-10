<?php
include_once(__DIR__ . '/db.php');

if (!isset($_GET['id'])) {
    header('Location: credit_card.php');
    exit();
}

$id = intval($_GET['id']);

/* Fetch credit card details */
$result = mysqli_query($conn, "SELECT * FROM credit_card WHERE card_id='$id'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    header('Location: creditcards.php');
    exit();
}

$error = '';

if (isset($_POST['update'])) {
    $customer_id = intval($_POST['customer_id']);
    $card_number = mysqli_real_escape_string($conn, $_POST['card_number']);
    $credit_limit = mysqli_real_escape_string($conn, $_POST['credit_limit']);
    $available_limit = mysqli_real_escape_string($conn, $_POST['available_limit']);
    $expiry_date = mysqli_real_escape_string($conn, $_POST['expiry_date']);

    if ($customer_id <= 0) {
        $error = 'Please enter a valid customer ID.';
    } elseif ($card_number === '') {
        $error = 'Please enter a card number.';
    } elseif ($credit_limit === '' || !is_numeric($credit_limit) || $credit_limit <= 0) {
        $error = 'Please enter a valid credit limit.';
    } elseif ($available_limit === '' || !is_numeric($available_limit) || $available_limit < 0) {
        $error = 'Please enter a valid available limit.';
    } elseif ($expiry_date === '') {
        $error = 'Expiry date is required.';
    } else {
        $sql = "UPDATE credit_card SET 
                customer_id='$customer_id',
                card_number='$card_number',
                credit_limit='$credit_limit',
                available_limit='$available_limit',
                expiry_date='$expiry_date'
                WHERE card_id='$id'";

        if (mysqli_query($conn, $sql)) {
            header("Location: creditcards.php");
            exit();
        } else {
            $error = 'Database error: ' . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Credit Card</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7fc; padding: 20px; }
        .container { width: 520px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 0 12px rgba(0,0,0,0.08); }
        h2 { color: #0d47a1; text-align: center; margin-bottom: 20px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; }
        input { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { background: #28a745; color: white; border: none; padding: 12px; width: 100%; border-radius: 5px; cursor: pointer; font-weight: bold; }
        button:hover { background: #218838; }
        a { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #0d47a1; }
        .error { color: #dc3545; margin-bottom: 15px; padding: 12px; background: #f8d7da; border-radius: 5px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Credit Card</h2>

    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Card ID</label>
        <input type="text" value="<?php echo (int)$row['card_id']; ?>" disabled>

        <label>Customer ID</label>
        <input type="number" name="customer_id" min="1" required value="<?php echo (int)$row['customer_id']; ?>">

        <label>Card Number</label>
        <input type="text" name="card_number" required value="<?php echo htmlspecialchars($row['card_number']); ?>">

        <label>Credit Limit</label>
        <input type="number" name="credit_limit" step="0.01" min="0.01" required value="<?php echo htmlspecialchars($row['credit_limit']); ?>">

        <label>Available Limit</label>
        <input type="number" name="available_limit" step="0.01" min="0" required value="<?php echo htmlspecialchars($row['available_limit']); ?>">

        <label>Expiry Date</label>
        <input type="date" name="expiry_date" required value="<?php echo htmlspecialchars($row['expiry_date']); ?>">

        <button type="submit" name="update">Update Credit Card</button>
    </form>

    <a href="credit_card.php">← Back to Credit Cards</a>
</div>

</body>
</html>
