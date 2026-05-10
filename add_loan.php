<?php
include_once(__DIR__ . '/db.php');

$error = '';

$customers = mysqli_query($conn, "SELECT customer_id, customer_name FROM customer ORDER BY customer_name");

if(isset($_POST['submit'])) {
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
        // Get next loan_id
        $result = mysqli_query($conn, "SELECT MAX(loan_id) AS max_id FROM loan");
        $row = mysqli_fetch_assoc($result);
        $next_id = ($row['max_id'] ?? 0) + 1;

        $sql = "INSERT INTO loan (loan_id, customer_id, loan_type, loan_amount, interest_rate, tenure, loan_status)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'iisddis', $next_id, $customer_id, $loan_type, $loan_amount, $interest_rate, $tenure, $loan_status);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: loans.php");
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
    <title>Add Loan</title>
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

<h2>Add Loan</h2>

<?php if ($error): ?>
    <div class="error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form method="POST">
    <label>Customer</label>
    <select name="customer_id" required>
        <option value="">Select customer</option>
        <?php if ($customers && mysqli_num_rows($customers) > 0): ?>
            <?php while ($customer = mysqli_fetch_assoc($customers)): ?>
                <option value="<?php echo (int)$customer['customer_id']; ?>"><?php echo htmlspecialchars($customer['customer_name'] . ' (ID ' . $customer['customer_id'] . ')'); ?></option>
            <?php endwhile; ?>
        <?php else: ?>
            <option value="" disabled>No customers available</option>
        <?php endif; ?>
    </select>

    <label>Loan Type</label>
    <input type="text" name="loan_type" placeholder="e.g., Home Loan, Personal Loan" required>

    <label>Loan Amount</label>
    <input type="number" name="loan_amount" step="0.01" min="0.01" required>

    <label>Interest Rate (%)</label>
    <input type="number" name="interest_rate" step="0.01" min="0" required>

    <label>Tenure (Months)</label>
    <input type="number" name="tenure" min="1" required>

    <label>Loan Status</label>
    <select name="loan_status" required>
        <option value="">Select status</option>
        <option value="Pending">Pending</option>
        <option value="Approved">Approved</option>
        <option value="Rejected">Rejected</option>
        <option value="Active">Active</option>
        <option value="Closed">Closed</option>
    </select>

    <button type="submit" name="submit">Add Loan</button>
</form>

</body>
</html>
