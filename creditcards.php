<?php
include_once(__DIR__ . '/db.php');

$query = "SELECT cc.*
          FROM credit_card cc
          ORDER BY cc.card_id DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Credit Card Management</title>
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
            text-decoration: none;
            background: #007bff;
            color: white;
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

<h1>Credit Card Management</h1>

<div class="top-actions">
    <a href="add_creditcard.php">Add New Credit Card</a>
    <a href="delete_all_creditcards.php" style="background: #dc3545; margin-left: 10px;" onclick="return confirm('Are you sure you want to delete ALL credit cards?')">Delete All Credit Cards</a>
</div>

<table>
    <thead>
        <tr>
            <th>Card ID</th>
            <th>Customer ID</th>
            <th>Card Number</th>
            <th>Credit Limit</th>
            <th>Available Limit</th>
            <th>Expiry Date</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['card_id']; ?></td>
                    <td><?php echo $row['customer_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['card_number']); ?></td>
                    <td>₹<?php echo number_format($row['credit_limit'], 2); ?></td>
                    <td>₹<?php echo number_format($row['available_limit'], 2); ?></td>
                    <td><?php echo $row['expiry_date']; ?></td>
                    <td>
                        <a href="edit_creditcard.php?id=<?php echo $row['card_id']; ?>" class="edit">Edit</a>
                        <a href="delete_creditcards.php?id=<?php echo $row['card_id']; ?>"
                           class="delete"
                           onclick="return confirm('Are you sure you want to delete this credit card?');">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">No credit card records found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>