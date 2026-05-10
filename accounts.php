<?php
include_once(__DIR__ . '/db.php');

$query = "SELECT a.*, c.customer_name, b.branch_name
          FROM account a
          LEFT JOIN customer c ON a.customer_id = c.customer_id
          LEFT JOIN branch b ON a.branch_id = b.branch_id
          ORDER BY a.account_id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Accounts</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f4f7fc; }
        h2 { color: #0d47a1; }
        .top-actions { margin-bottom: 20px; }
        .top-actions a { display: inline-block; margin-right: 10px; padding: 10px 16px; border-radius: 5px; text-decoration: none; color: white; }
        .add-btn { background: #007bff; }
        .delete-all { background: #dc3545; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.08); }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #0d47a1; color: white; }
        tr:hover { background: #f9f9f9; }
        .btn { padding: 8px 12px; border-radius: 5px; text-decoration: none; color: white; }
        .edit { background: #28a745; }
        .delete { background: #dc3545; }
    </style>
</head>
<body>
    <h2>Accounts</h2>

    <div class="top-actions">
        <a href="add_account.php" class="add-btn">+ Add New Account</a>
        <a href="delete_all_accounts.php" class="delete-all" onclick="return confirm('Delete all accounts? This cannot be undone.');">Delete All Accounts</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Account ID</th>
                <th>Customer</th>
                <th>Branch</th>
                <th>Type</th>
                <th>Balance</th>
                <th>Open Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['account_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['customer_name'] ?: $row['customer_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['branch_name'] ?: $row['branch_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['account_type']); ?></td>
                        <td><?php echo htmlspecialchars(number_format($row['balance'], 2)); ?></td>
                        <td><?php echo htmlspecialchars($row['open_date']); ?></td>
                        <td>
                            <a href="edit_account.php?id=<?php echo (int)$row['account_id']; ?>" class="btn edit">Edit</a>
                            <a href="delete_account.php?id=<?php echo (int)$row['account_id']; ?>" class="btn delete" onclick="return confirm('Delete this account?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">No accounts found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
