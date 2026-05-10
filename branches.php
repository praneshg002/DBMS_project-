<?php
include_once(__DIR__ . '/db.php');
$result = mysqli_query($conn, "SELECT * FROM branch ORDER BY branch_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Branch Management</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7fc; padding: 20px; }
        h1 { color: #0d47a1; }
        .top-actions { margin-bottom: 20px; }
        .top-actions a { display: inline-block; text-decoration: none; background: #007bff; color: white; padding: 10px 16px; border-radius: 6px; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.08); }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #0d47a1; color: white; }
        .edit, .delete { color: white; padding: 6px 10px; border-radius: 5px; text-decoration: none; }
        .edit { background: #28a745; }
        .delete { background: #dc3545; }
    </style>
</head>
<body>
    <h1>Branch Management</h1>
    <div class="top-actions">
        <a href="add_branch.php">Add New Branch</a>
        <a href="delete_all_branches.php" style="background: #dc3545; margin-left: 10px;" onclick="return confirm('Are you sure you want to delete ALL branches?')">Delete All Branches</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Branch Name</th>
                <th>Address</th>
                <th>IFSC Code</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo (int)$row['branch_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['branch_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['branch_address']); ?></td>
                        <td><?php echo htmlspecialchars($row['ifsc_code']); ?></td>
                        <td>
                            <a href="edit_branch.php?id=<?php echo (int)$row['branch_id']; ?>" class="edit">Edit</a>
                            <a href="delete_branch.php?id=<?php echo (int)$row['branch_id']; ?>" class="delete" onclick="return confirm('Delete branch?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">No branches found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
