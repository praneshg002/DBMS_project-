<!-- transaction.php -->
<?php
include_once(__DIR__ . '/db.php');

$query = "SELECT t.*, a.account_id, c.customer_name
          FROM transaction t
          LEFT JOIN account a ON t.account_id = a.account_id
          LEFT JOIN customer c ON a.customer_id = c.customer_id
          ORDER BY t.transaction_id DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaction Management</title>
    <style>
        body { font-family: Arial; background: #f4f7fc; padding: 20px; }
        h1 { color: #0d47a1; }
        .top-actions a {
            background: #007bff;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
        }
        th {
            background: #0d47a1;
            color: white;
        }
        .edit, .delete {
            color: white;
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 4px;
        }
        .edit { background: #28a745; }
        .delete { background: #dc3545; }
    </style>
</head>
<body>

<h1>Transaction Management</h1>

<div class="top-actions">
    <a href="add_transaction.php">Add Transaction</a>
    <a href="delete_all_transactions.php" style="background: #dc3545; margin-left: 10px;" onclick="return confirm('Are you sure you want to delete ALL transactions?')">Delete All Transactions</a>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Account No</th>
        <th>Date</th>
        <th>Type</th>
        <th>Amount</th>
        <th>Balance After</th>
        <th>Action</th>
    </tr>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo (int)$row['transaction_id']; ?></td>
            <td><?php echo htmlspecialchars($row['customer_name'] ?: 'N/A'); ?></td>
            <td><?php echo (int)$row['account_id']; ?></td>
            <td><?php echo htmlspecialchars($row['transaction_date']); ?></td>
            <td><?php echo htmlspecialchars($row['transaction_type']); ?></td>
            <td>₹<?php echo number_format($row['amount'], 2); ?></td>
            <td>₹<?php echo number_format($row['balance_after'], 2); ?></td>
            <td>
                <a href="edit_transaction.php?id=<?php echo (int)$row['transaction_id']; ?>" class="edit">Edit</a>
                <a href="delete_transaction.php?id=<?php echo (int)$row['transaction_id']; ?>" class="delete" onclick="return confirm('Delete transaction?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="8">No transactions found.</td></tr>
    <?php endif; ?>
</table>

</body>
</html>