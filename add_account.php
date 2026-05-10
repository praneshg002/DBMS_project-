<?php
include_once(__DIR__ . '/db.php');

$error = '';
$account_id = '';
$customer_id = '';
$branch_id = '';
$account_type = '';
$balance = '';
$open_date = '';

if(isset($_POST['submit'])) {
    $account_id = intval($_POST['account_id']);
    $customer_id = intval($_POST['customer_id']);
    $branch_id = intval($_POST['branch_id']);
    $account_type = mysqli_real_escape_string($conn, $_POST['account_type']);
    $balance = mysqli_real_escape_string($conn, $_POST['balance']);
    $open_date = mysqli_real_escape_string($conn, $_POST['open_date']);

    if ($account_id <= 0) {
        $error = 'Please enter a valid account ID.';
    } elseif ($customer_id <= 0 || $branch_id <= 0) {
        $error = 'Please enter valid customer and branch IDs.';
    } elseif ($account_type === '') {
        $error = 'Please choose an account type.';
    } elseif ($balance === '' || !is_numeric($balance) || $balance < 0) {
        $error = 'Please enter a valid balance.';
    } elseif ($open_date === '') {
        $error = 'Open date is required.';
    } else {
        $sql = "INSERT INTO account (account_id, customer_id, branch_id, account_type, balance, open_date) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'iiisss', $account_id, $customer_id, $branch_id, $account_type, $balance, $open_date);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: accounts.php");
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
    <title>Add Account</title>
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

<h2>Add Account</h2>

<?php if ($error): ?>
    <div class="error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form method="POST">
    <label>Account ID</label>
    <input type="number" name="account_id" placeholder="Account ID" min="1" required value="<?php echo htmlspecialchars($account_id); ?>"><br><br>

    <label>Customer ID</label>
    <input type="number" name="customer_id" placeholder="Customer ID" min="1" required value="<?php echo htmlspecialchars($customer_id); ?>"><br><br>

    <label>Branch ID</label>
    <input type="number" name="branch_id" placeholder="Branch ID" min="1" required value="<?php echo htmlspecialchars($branch_id); ?>"><br><br>

    <label>Account Type</label>
    <input type="text" name="account_type" placeholder="e.g., Savings, Current, Fixed Deposit" required value="<?php echo htmlspecialchars($account_type); ?>"><br><br>

    <label>Balance</label>
    <input type="number" name="balance" step="0.01" min="0" required value="<?php echo htmlspecialchars($balance); ?>">

    <label>Open Date</label>
    <input type="date" name="open_date" required value="<?php echo htmlspecialchars($open_date); ?>">
    

    <button type="submit" name="submit">Create Account</button>
</form>

</body>
</html>
