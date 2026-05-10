<?php
include_once(__DIR__ . '/db.php');
$error = '';
$branch_id = '';

if (isset($_POST['submit'])) {
    $branch_id = intval($_POST['branch_id']);
    $branch_name = mysqli_real_escape_string($conn, $_POST['branch_name']);
    $branch_address = mysqli_real_escape_string($conn, $_POST['branch_address']);
    $ifsc_code = mysqli_real_escape_string($conn, $_POST['ifsc_code']);

    if ($branch_id <= 0) {
        $error = 'Please enter a valid branch ID.';
    } elseif ($branch_name === '' || $ifsc_code === '') {
        $error = 'Branch name and IFSC code are required.';
    } else {
        $sql = "INSERT INTO branch (branch_id, branch_name, branch_address, ifsc_code) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'isss', $branch_id, $branch_name, $branch_address, $ifsc_code);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header('Location: branches.php');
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
    <title>Add Branch</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7fc; padding: 20px; }
        form { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 12px rgba(0,0,0,0.08); max-width: 520px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #007bff; color: white; border: none; padding: 12px 16px; border-radius: 5px; cursor: pointer; }
        .error { margin-bottom: 15px; color: #dc3545; }
    </style>
</head>
<body>
    <h1>Add Branch</h1>
    <?php if ($error): ?><div class="error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <form method="POST">
        <label>Branch ID</label>
        <input type="number" name="branch_id" placeholder="Branch ID" min="1" required value="<?php echo htmlspecialchars($branch_id); ?>"><br><br>

        <label>Branch Name</label>
        <input type="text" name="branch_name" required>

        <label>Branch Address</label>
        <textarea name="branch_address"></textarea>

        <label>IFSC Code</label>
        <input type="text" name="ifsc_code" required>

        <button type="submit" name="submit">Create Branch</button>
    </form>
</body>
</html>
