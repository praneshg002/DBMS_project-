<?php
include_once(__DIR__ . '/db.php');

if (!isset($_GET['id'])) {
    header('Location: loans.php');
    exit();
}

$id = intval($_GET['id']);

/* Fetch loan details */
$result = mysqli_query($conn, "SELECT * FROM loan WHERE loan_id='$id'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    header('Location: loans.php');
    exit();
}

$customers = mysqli_query($conn, "SELECT customer_id, customer_name FROM customer ORDER BY customer_name");

if (isset($_POST['update'])) {
    $customer_id = intval($_POST['customer_id']);
    $loan_type = mysqli_real_escape_string($conn, $_POST['loan_type']);
    $loan_amount = mysqli_real_escape_string($conn, $_POST['loan_amount']);
    $interest_rate = mysqli_real_escape_string($conn, $_POST['interest_rate']);
    $tenure = intval($_POST['tenure']);
    $loan_status = mysqli_real_escape_string($conn, $_POST['loan_status']);

    if ($customer_id <= 0) {
        $error = 'Please select a valid customer.';
    } elseif ($loan_type === '') {
        $error = 'Please enter a loan type.';
    } elseif ($loan_amount === '' || !is_numeric($loan_amount) || $loan_amount <= 0) {
        $error = 'Please enter a valid loan amount.';
    } elseif ($interest_rate === '' || !is_numeric($interest_rate) || $interest_rate < 0) {
        $error = 'Please enter a valid interest rate.';
    } elseif ($tenure <= 0) {
        $error = 'Please enter a valid tenure.';
    } elseif ($loan_status === '') {
        $error = 'Please select a loan status.';
    } else {
        $sql = "UPDATE loan SET
                customer_id='$customer_id',
                loan_type='$loan_type',
                loan_amount='$loan_amount',
                interest_rate='$interest_rate',
                tenure='$tenure',
                loan_status='$loan_status'
                WHERE loan_id='$id'";

        if (mysqli_query($conn, $sql)) {
            header("Location: loans.php");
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
    <title>Edit Loan</title>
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
    <h2>Edit Loan</h2>

    <?php if (isset($error)): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Loan ID</label>
        <input type="text" value="<?php echo (int)$row['loan_id']; ?>" disabled>

        <label>Customer</label>
        <select name="customer_id" required>
            <option value="">Select customer</option>
            <?php if ($customers && mysqli_num_rows($customers) > 0): ?>
                <?php while ($customer = mysqli_fetch_assoc($customers)): ?>
                    <option value="<?php echo (int)$customer['customer_id']; ?>" 
                        <?php echo $customer['customer_id'] == $row['customer_id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($customer['customer_name'] . ' (ID ' . $customer['customer_id'] . ')'); ?>
                    </option>
                <?php endwhile; ?>
            <?php endif; ?>
        </select>

        <label>Loan Type</label>
        <input type="text" name="loan_type" value="<?php echo htmlspecialchars($row['loan_type']); ?>" required>

        <label>Loan Amount</label>
        <input type="number" name="loan_amount" step="0.01" min="0.01" value="<?php echo htmlspecialchars($row['loan_amount']); ?>" required>

        <label>Interest Rate (%)</label>
        <input type="number" name="interest_rate" step="0.01" min="0" value="<?php echo htmlspecialchars($row['interest_rate']); ?>" required>

        <label>Tenure (Months)</label>
        <input type="number" name="tenure" min="1" value="<?php echo (int)$row['tenure']; ?>" required>

        <label>Loan Status</label>
        <select name="loan_status" required>
            <option value="Pending" <?php echo $row['loan_status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
            <option value="Approved" <?php echo $row['loan_status'] === 'Approved' ? 'selected' : ''; ?>>Approved</option>
            <option value="Rejected" <?php echo $row['loan_status'] === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
            <option value="Active" <?php echo $row['loan_status'] === 'Active' ? 'selected' : ''; ?>>Active</option>
            <option value="Closed" <?php echo $row['loan_status'] === 'Closed' ? 'selected' : ''; ?>>Closed</option>
        </select>

        <button type="submit" name="update">Update Loan</button>
    </form>

    <a href="loans.php">← Back to Loans</a>
</div>

</body>
</html>
