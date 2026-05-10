<?php
include_once(__DIR__ . '/db.php');

if(isset($_POST['submit'])) {
    $customer_id = intval($_POST['customer_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    if ($customer_id <= 0) {
        echo "Error: Please enter a valid customer ID.";
        exit();
    }

    $sql = "INSERT INTO customer (customer_id, customer_name, dob, phone, email, address) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'isssss', $customer_id, $name, $dob, $phone, $email, $address);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: customers.php");
            exit();
        }

        mysqli_stmt_close($stmt);
    }

    // If we reach here, there was an error
    echo "Error: " . mysqli_error($conn);
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Customer</title>
</head>
<body>

<h2>Add Customer</h2>

<form method="POST">
    <input type="number" name="customer_id" placeholder="Customer ID" min="1" required><br><br>
    <input type="text" name="name" placeholder="Customer Name" required><br><br>
    <input type="date" name="dob" required><br><br>
    <input type="text" name="phone" placeholder="Phone Number" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <textarea name="address" placeholder="Address" required></textarea><br><br>
    <button type="submit" name="submit">Save</button>
</form>

</body>
</html>