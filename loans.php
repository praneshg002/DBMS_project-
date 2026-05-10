<?php
include_once(__DIR__ . '/db.php');

$query = "SELECT l.*
          FROM loan l
          ORDER BY l.loan_id DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Loan Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fc;
            padding: 20px;
        }

        h1 {
            color: #0d47a1;
        }

        .top-actions {
            margin-bottom: 20px;
        }

        .top-actions a {
            display: inline-block;
            background: #007bff;
            color: white;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.08);
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #0d47a1;
            color: white;
        }

        .edit, .delete {
            color: white;
            padding: 6px 10px;
            border-radius: 5px;
            text-decoration: none;
        }

        .edit {
            background: #28a745;
        }

        .delete {
            background: #dc3545;
        }
    </style>
</head>
<body>

<h1>Loan Management</h1>

<div class="top-actions">
    <a href="add_loan.php">Add New Loan</a>
    <a href="delete_all_loans.php" style="background: #dc3545; margin-left: 10px;" onclick="return confirm('Are you sure you want to delete ALL loans?')">Delete All Loans</a>
</div>

<table>
    <thead>
        <tr>
            <th>Loan ID</th>
            <th>Customer ID</th>
            <th>Loan Type</th>
            <th>Loan Amount</th>
            <th>Interest Rate</th>
            <th>Tenure (Months)</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['loan_id']; ?></td>
                    <td><?php echo $row['customer_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['loan_type']); ?></td>
                    <td>₹<?php echo number_format($row['loan_amount'], 2); ?></td>
                    <td><?php echo $row['interest_rate']; ?>%</td>
                    <td><?php echo $row['tenure']; ?></td>
                    <td><?php echo htmlspecialchars($row['loan_status']); ?></td>
                    <td>
                        <a href="edit_loan.php?id=<?php echo $row['loan_id']; ?>" class="edit">Edit</a>
                        <a href="delete_loan.php?id=<?php echo $row['loan_id']; ?>"
                           class="delete"
                           onclick="return confirm('Are you sure you want to delete this loan?');">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="8">No loan records found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>