<?php
include_once(__DIR__ . '/db.php');

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Account ID.");
}

$account_id = (int)$_GET['id'];

/* Fetch existing account details */
$query = "SELECT * FROM account WHERE account_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $account_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    die("Account not found.");
}

$account = mysqli_fetch_assoc($result);

/* Fetch Customers */
$customers = mysqli_query($conn, "SELECT customer_id, customer_name FROM customer ORDER BY customer_name");

/* Fetch Branches */
$branches = mysqli_query($conn, "SELECT branch_id, branch_name FROM branch ORDER BY branch_name");

/* Update Account */
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_id  = (int)$_POST['customer_id'];
    $branch_id    = (int)$_POST['branch_id'];
    $account_type = trim($_POST['account_type']);
    $balance      = (float)$_POST['balance'];
    $open_date    = $_POST['open_date'];

    $update = "UPDATE account 
               SET customer_id = ?, 
                   branch_id = ?, 
                   account_type = ?, 
                   balance = ?, 
                   open_date = ?
               WHERE account_id = ?";

    $stmt = mysqli_prepare($conn, $update);
    mysqli_stmt_bind_param(
        $stmt,
        "iisssi",
        $customer_id,
        $branch_id,
        $account_type,
        $balance,
        $open_date,
        $account_id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: accounts.php?updated=success");
        exit();
    } else {
        $error = "Error updating account: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Account</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fc;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        h2 {
            color: #0d47a1;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            margin-top: 25px;
            background: #28a745;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #218838;
        }

        .back-btn {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #0d47a1;
        }

        .error {
            color: red;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Account</h2>

    <?php if(isset($error)): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Customer</label>
        <select name="customer_id" required>
            <option value="">Select Customer</option>
            <?php while($customer = mysqli_fetch_assoc($customers)): ?>
                <option value="<?php echo $customer['customer_id']; ?>"
                    <?php if($customer['customer_id'] == $account['customer_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($customer['customer_name']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Branch</label>
        <select name="branch_id" required>
            <option value="">Select Branch</option>
            <?php while($branch = mysqli_fetch_assoc($branches)): ?>
                <option value="<?php echo $branch['branch_id']; ?>"
                    <?php if($branch['branch_id'] == $account['branch_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($branch['branch_name']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Account Type</label>
        <select name="account_type" required>
            <option value="Savings" <?php if($account['account_type'] == 'Savings') echo 'selected'; ?>>Savings</option>
            <option value="Current" <?php if($account['account_type'] == 'Current') echo 'selected'; ?>>Current</option>
            <option value="Fixed Deposit" <?php if($account['account_type'] == 'Fixed Deposit') echo 'selected'; ?>>Fixed Deposit</option>
        </select>

        <label>Balance</label>
        <input type="number" name="balance" step="0.01"
               value="<?php echo htmlspecialchars($account['balance']); ?>" required>

        <label>Open Date</label>
        <input type="date" name="open_date"
               value="<?php echo htmlspecialchars($account['open_date']); ?>" required>

        <button type="submit">Update Account</button>
    </form>

    <a href="accounts.php" class="back-btn">← Back to Accounts</a>
</div>

</body>
</html>