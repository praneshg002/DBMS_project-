<?php
include_once(__DIR__ . '/db.php');

$id = $_GET['id'];

/* Fetch Existing Branch Details */
$result = mysqli_query($conn, "SELECT * FROM branch WHERE branch_id='$id'");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $branch_name    = $_POST['branch_name'];
    $branch_address = $_POST['branch_address'];
    $ifsc_code      = $_POST['ifsc_code'];

    $sql = "UPDATE branch SET
            branch_name='$branch_name',
            branch_address='$branch_address',
            ifsc_code='$ifsc_code'
            WHERE branch_id='$id'";

    mysqli_query($conn, $sql);
    header("Location: branch.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Branch</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fc;
            padding: 20px;
        }

        .container {
            width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #0d47a1;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
            height: 100px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #218838;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #0d47a1;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Branch</h2>

    <form method="POST">
        <label>Branch Name</label>
        <input type="text" name="branch_name"
               value="<?php echo htmlspecialchars($row['branch_name']); ?>" required>

        <label>Branch Address</label>
        <textarea name="branch_address" required><?php echo htmlspecialchars($row['branch_address']); ?></textarea>

        <label>IFSC Code</label>
        <input type="text" name="ifsc_code"
               value="<?php echo htmlspecialchars($row['ifsc_code']); ?>" required>

        <button type="submit" name="update">Update Branch</button>
    </form>

    <a href="branch.php" class="back">← Back to Branch List</a>
</div>

</body>
</html>