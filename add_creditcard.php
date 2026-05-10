<?php
include_once(__DIR__ . '/db.php');

$error = '';
$card_id = '';
$customer_id = '';
$card_number = '';
$credit_limit = '';
$available_limit = '';
$expiry_date = '';

if(isset($_POST['submit'])) {
    $card_id = intval($_POST['card_id']);
    $customer_id = intval($_POST['customer_id']);
    $card_number = mysqli_real_escape_string($conn, $_POST['card_number']);
    $credit_limit = mysqli_real_escape_string($conn, $_POST['credit_limit']);
    $available_limit = mysqli_real_escape_string($conn, $_POST['available_limit']);
    $expiry_date = mysqli_real_escape_string($conn, $_POST['expiry_date']);

    if ($card_id <= 0) {
        $error = 'Please enter a valid card ID.';
    } elseif ($customer_id <= 0) {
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
        $sql = "INSERT INTO credit_card (card_id, customer_id, card_number, credit_limit, available_limit, expiry_date) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'iissss', $card_id, $customer_id, $card_number, $credit_limit, $available_limit, $expiry_date);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: add_creditcard.php");
                exit();
            }

            $error = 'Database error: ' . mysqli_error($conn);
            mysqli_stmt_close($stmt);
        } else {
            $error = 'Database prepare error: ' . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Credit Card</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f4f7fc; }
        form { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.08); max-width: 500px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; }
        input { width: 100%; padding: 10px; margin-bottom: 14px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #007bff; color: white; border: none; padding: 12px 16px; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .error { color: #dc3545; margin-bottom: 15px; padding: 10px; background: #f8d7da; border-radius: 5px; }
    </style>
</head>
<body>

<h2>Add Credit Card</h2>

<?php if ($error): ?>
    <div class="error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form method="POST">
    <label>Card ID</label>
    <input type="number" name="card_id" placeholder="Card ID" min="1" required value="<?php echo htmlspecialchars($card_id); ?>">

    <label>Customer ID</label>
    <input type="number" name="customer_id" placeholder="Customer ID" min="1" required value="<?php echo htmlspecialchars($customer_id); ?>">

    <label>Card Number</label>
    <input type="text" name="card_number" placeholder="Card Number" required value="<?php echo htmlspecialchars($card_number); ?>">

    <label>Credit Limit</label>
    <input type="number" name="credit_limit" step="0.01" min="0.01" required value="<?php echo htmlspecialchars($credit_limit); ?>">

    <label>Available Limit</label>
    <input type="number" name="available_limit" step="0.01" min="0" required value="<?php echo htmlspecialchars($available_limit); ?>">

    <label>Expiry Date</label>
    <input type="date" name="expiry_date" required value="<?php echo htmlspecialchars($expiry_date); ?>">

    <button type="submit" name="submit">Add Credit Card</button>
</form>

</body>
</html>
