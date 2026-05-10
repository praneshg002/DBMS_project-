<?php
include_once(__DIR__ . '/db.php');

$result = mysqli_query($conn, "SELECT * FROM customer ORDER BY customer_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Management</title>
    <style>
        body { font-family: Arial; background: #f4f7fc; padding: 20px; }
        h1 { color: #0d47a1; }
        .add-btn {
            background: #007bff; color: white;
            padding: 10px 20px; text-decoration: none; border-radius: 5px;
        }
        .delete-all {
            background: #dc3545; color: white;
            padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-left: 10px;
        }
        table {
            width: 100%; margin-top: 20px;
            border-collapse: collapse; background: white;
        }
        th, td {
            padding: 12px; border: 1px solid #ddd; text-align: center;
        }
        th { background: #0d47a1; color: white; }
        .edit, .delete {
            padding: 8px 15px; color: white; text-decoration: none; border-radius: 5px;
        }
        .edit { background: green; }
        .delete { background: red; }
    </style>
</head>
<body>

<h1>Customer Management</h1>

<a href="add_customer.php" class="add-btn">Add New Customer</a>
<a href="delete_all_customers.php" class="delete-all" onclick="return confirm('Are you sure you want to delete ALL customers?')">Delete All Customers</a>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>DOB</th>
    <th>Phone</th>
    <th>Email</th>
    <th>Address</th>
    <th>Action</th>
</tr>

<?php if (mysqli_num_rows($result) > 0): ?>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo (int)$row['customer_id']; ?></td>
            <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
            <td><?php echo htmlspecialchars($row['dob']); ?></td>
            <td><?php echo htmlspecialchars($row['phone']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['address']); ?></td>
            <td>
                <a href="edit_customer.php?id=<?php echo (int)$row['customer_id']; ?>" class="edit">Edit</a>
                <a href="delete_customer.php?id=<?php echo (int)$row['customer_id']; ?>" 
                   class="delete" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr><td colspan="7">No customers found.</td></tr>
<?php endif; ?>

</table>

</body>
</html>