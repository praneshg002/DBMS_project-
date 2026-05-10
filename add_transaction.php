<?php
include_once(__DIR__ . '/db.php');

$error = '';

$accounts = mysqli_query($conn, "SELECT a.account_id, c.customer_name, a.balance
                                 FROM account a
                                 LEFT JOIN customer c ON a.customer_id = c.customer_id
                                 ORDER BY a.account_id");

if(isset($_POST['submit'])) {
    $account_id = intval($_POST['account_id']);
    $transaction_date = mysqli_real_escape_string($conn, $_POST['transaction_date']);
    $transaction_type = mysqli_real_escape_string($conn, $_POST['transaction_type']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $balance_after = mysqli_real_escape_string($conn, $_POST['balance_after']);

    if ($account_id <= 0) {
        $error = 'Please select a valid account.';
    } elseif ($transaction_type === '') {
        $error = 'Please choose a transaction type.';
    } elseif ($amount === '' || !is_numeric($amount) || $amount <= 0) {
        $error = 'Please enter a valid amount.';
    } elseif ($balance_after === '' || !is_numeric($balance_after)) {
        $error = 'Please enter a valid balance after.';
    } elseif ($transaction_date === '') {
        $error = 'Transaction date is required.';
    } else {
        // Get next transaction_id
        $result = mysqli_query($conn, "SELECT MAX(transaction_id) AS max_id FROM `transaction`");
        $row = mysqli_fetch_assoc($result);
        $next_id = ($row['max_id'] ?? 0) + 1;

        $sql = "INSERT INTO `transaction` (transaction_id, account_id, transaction_date, transaction_type, amount, balance_after)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'iissss', $next_id, $account_id, $transaction_date, $transaction_type, $amount, $balance_after);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: transactions.php");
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
    <title>Add Transaction</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f4f7fc; }
        form { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.08); max-width: 500px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; margin-bottom: 14px; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #007bff; color: white; border: none; padding: 12px 16px; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .error { color: #dc3545; margin-bottom: 15px; }
    </style>
</head>
<body>

<h2>Add Transaction</h2>

<?php if ($error): ?>
    <div class="error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form method="POST">
    <label>Account</label>
    <select name="account_id" required>
        <option value="">Select account</option>
        <?php if ($accounts && mysqli_num_rows($accounts) > 0): ?>
            <?php while ($account = mysqli_fetch_assoc($accounts)): ?>
                <option value="<?php echo (int)$account['account_id']; ?>">
                    <?php echo htmlspecialchars('Account ' . $account['account_id'] . ' - ' . $account['customer_name'] . ' (Balance: ₹' . number_format($account['balance'], 2) . ')'); ?>
                </option>
            <?php endwhile; ?>
        <?php else: ?>
            <option value="" disabled>No accounts available</option>
        <?php endif; ?>
    </select>

    <label>Transaction Date</label>
    <input type="date" name="transaction_date" required>

    <label>Transaction Type</label>
    <select name="transaction_type" required>
        <option value="">Select type</option>
        <option value="Deposit">Deposit</option>
        <option value="Withdrawal">Withdrawal</option>
        <option value="Transfer">Transfer</option>
    </select>

    <label>Amount</label>
    <input type="number" name="amount" step="0.01" min="0.01" required>

    <label>Balance After</label>
    <input type="number" name="balance_after" step="0.01" required>

    <button type="submit" name="submit">Add Transaction</button>
</form>

</body>
</html>
