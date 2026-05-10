<?php
include_once(__DIR__ . '/db.php');

if (!isset($_GET['id'])) {
    header('Location: branches.php');
    exit();
}

$id = intval($_GET['id']);

/* Fetch branch details */
$result = mysqli_query($conn, "SELECT * FROM branch WHERE branch_id='$id'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    header('Location: branches.php');
    exit();
}

if (isset($_POST['update'])) {
    $branch_name = mysqli_real_escape_string($conn, $_POST['branch_name']);
    $branch_address = mysqli_real_escape_string($conn, $_POST['branch_address']);
    $ifsc_code = mysqli_real_escape_string($conn, $_POST['ifsc_code']);

    if ($branch_name === '' || $ifsc_code === '') {
        $error = 'Branch name and IFSC code are required.';
    } else {
        $sql = "UPDATE branch SET
                branch_name='$branch_name',
                branch_address='$branch_address',
                ifsc_code='$ifsc_code'
                WHERE branch_id='$id'";

        if (mysqli_query($conn, $sql)) {
            header("Location: branches.php");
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
    <title>Edit Branch</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7fc; padding: 20px; }
        .container { width: 520px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 0 12px rgba(0,0,0,0.08); }
        h2 { color: #0d47a1; text-align: center; margin-bottom: 20px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { background: #28a745; color: white; border: none; padding: 12px; width: 100%; border-radius: 5px; cursor: pointer; font-weight: bold; }
        button:hover { background: #218838; }
        a { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #0d47a1; }
        .error { color: #dc3545; margin-bottom: 15px; padding: 12px; background: #f8d7da; border-radius: 5px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Branch</h2>

    <?php if (isset($error)): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Branch ID</label>
        <input type="text" value="<?php echo (int)$row['branch_id']; ?>" disabled>

        <label>Branch Name</label>
        <input type="text" name="branch_name" value="<?php echo htmlspecialchars($row['branch_name']); ?>" required>

        <label>Branch Address</label>
        <textarea name="branch_address"><?php echo htmlspecialchars($row['branch_address']); ?></textarea>

        <label>IFSC Code</label>
        <input type="text" name="ifsc_code" value="<?php echo htmlspecialchars($row['ifsc_code']); ?>" required>

        <button type="submit" name="update">Update Branch</button>
    </form>

    <a href="branches.php">← Back to Branches</a>
</div>

</body>
</html>
