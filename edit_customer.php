<?php
include_once(__DIR__ . '/db.php');

if (!isset($_GET['id'])) {
    header('Location: customers.php');
    exit();
}

$id = intval($_GET['id']);

/* Fetch customer details */
$result = mysqli_query($conn, "SELECT * FROM customer WHERE customer_id='$id'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    header('Location: customers.php');
    exit();
}

if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $sql = "UPDATE customer SET
            customer_name='$name',
            dob='$dob',
            phone='$phone',
            email='$email',
            address='$address'
            WHERE customer_id='$id'";

    mysqli_query($conn, $sql);
    header("Location: customers.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer</title>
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
            color: #0d47a1;
            text-align: center;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #218838;
        }

        a {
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
    <h2>Edit Customer</h2>

    <form method="POST">
        <label>Customer Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($row['customer_name']); ?>" required>

        <label>Date of Birth</label>
        <input type="date" name="dob" value="<?php echo htmlspecialchars($row['dob']); ?>" required>

        <label>Phone</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($row['phone']); ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>

        <label>Address</label>
        <textarea name="address" required><?php echo htmlspecialchars($row['address']); ?></textarea>

        <button type="submit" name="update">Update Customer</button>
    </form>

    <a href="customers.php">← Back to Customers</a>
</div>

</body>
</html>