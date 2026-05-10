<?php
include_once(__DIR__ . '/db.php');

if (!isset($_GET['id'])) {
    header('Location: transactions.php');
    exit();
}

$id = intval($_GET['id']);

/* Fetch transaction details */
$result = mysqli_query($conn, "SELECT * FROM `transaction` WHERE transaction_id='$id'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    header('Location: transactions.php');
    exit();
}

$accounts = mysqli_query($conn, "SELECT a.account_id, c.customer_name, a.balance
                                 FROM account a
                                 LEFT JOIN customer c ON a.customer_id = c.customer_id
                                 ORDER BY a.account_id");

if (isset($_POST['update'])) {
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
        $sql = "UPDATE `transaction` SET
                account_id='$account_id',
                transaction_date='$transaction_date',
                transaction_type='$transaction_type',
                amount='$amount',
                balance_after='$balance_after'
                WHERE transaction_id='$id'";

        if (mysqli_query($conn, $sql)) {
            header("Location: transactions.php");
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
    <title>Edit Transaction</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7fc; padding: 20px; }
        .container { width: 520px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 0 12px rgba(0,0,0,0.08); }
        h2 { color: #0d47a1; text-align: center; margin-bottom: 20px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { background: #28a745; color: white; border: none; padding: 12px; width: 100%; border-radius: 5px; cursor: pointer; font-weight: bold; }
        button:hover { background: #218838; }
        a { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #0d47a1; }
        .error { color: #dc3545; margin-bottom: 15px; padding: 12px; background: #f8d7da; border-radius: 5px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Transaction</h2>

    <?php if (isset($error)): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Transaction ID</label>
        <input type="text" value="<?php echo (int)$row['transaction_id']; ?>" disabled>

        <label>Account</label>
        <select name="account_id" required>
            <option value="">Select account</option>
            <?php if ($accounts && mysqli_num_rows($accounts) > 0): ?>
                <?php while ($account = mysqli_fetch_assoc($accounts)): ?>
                    <option value="<?php echo (int)$account['account_id']; ?>" 
                        <?php echo $account['account_id'] == $row['account_id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars('Account ' . $account['account_id'] . ' - ' . $account['customer_name'] . ' (Balance: ₹' . number_format($account['balance'], 2) . ')'); ?>
                    </option>
                <?php endwhile; ?>
            <?php endif; ?>
        </select>

        <label>Transaction Date</label>
        <input type="date" name="transaction_date" value="<?php echo htmlspecialchars($row['transaction_date']); ?>" required>

        <label>Transaction Type</label>
        <select name="transaction_type" required>
            <option value="Deposit" <?php echo $row['transaction_type'] === 'Deposit' ? 'selected' : ''; ?>>Deposit</option>
            <option value="Withdrawal" <?php echo $row['transaction_type'] === 'Withdrawal' ? 'selected' : ''; ?>>Withdrawal</option>
            <option value="Transfer" <?php echo $row['transaction_type'] === 'Transfer' ? 'selected' : ''; ?>>Transfer</option>
        </select>

        <label>Amount</label>
        <input type="number" name="amount" step="0.01" min="0.01" value="<?php echo htmlspecialchars($row['amount']); ?>" required>

        <label>Balance After</label>
        <input type="number" name="balance_after" step="0.01" value="<?php echo htmlspecialchars($row['balance_after']); ?>" required>

        <button type="submit" name="update">Update Transaction</button>
    </form>

    <a href="transactions.php">← Back to Transactions</a>
</div>

</body>
</html>
