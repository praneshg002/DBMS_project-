<?php
include_once(__DIR__ . '/db.php');

function safe_count($conn, $table) {
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM `$table`");
    if (!$result) {
        return 0;
    }
    $row = mysqli_fetch_assoc($result);
    return (int)($row['total'] ?? 0);
}

$counts = [
    'Customers' => safe_count($conn, 'customer'),
    'Accounts' => safe_count($conn, 'account'),
    'Branches' => safe_count($conn, 'branch'),
    'Loans' => safe_count($conn, 'loan'),
    'Credit Cards' => safe_count($conn, 'credit_card'),
    'Transactions' => safe_count($conn, 'transaction'),
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banking Management System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            background: #f4f7fc;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #0d47a1;
            color: white;
            padding: 20px;
            position: fixed;
            top: 0;
            left: 0;
            overflow-y: auto;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar ul li {
            margin: 10px 0;
        }

        .sidebar ul li a {
            display: block;
            padding: 15px;
            color: white;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            transition: 0.3s;
        }

        .sidebar ul li a:hover {
            background: #1565c0;
        }

        /* Main Content */
        .main-content {
            margin-left: 270px;
            width: calc(100% - 270px);
            padding: 30px;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .header h1 {
            color: #0d47a1;
            margin-bottom: 10px;
        }

        .top-actions {
            margin-bottom: 20px;
        }

        .add {
            display: inline-block;
            margin-bottom: 20px;
            padding: 12px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .add:hover {
            background: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        table th,
        table td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        table th {
            background: #0d47a1;
            color: white;
        }

        table tr:hover {
            background: #f9f9f9;
        }

        .btn {
            display: inline-block;
            padding: 8px 15px;
            margin: 2px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }

        .edit {
            background: #28a745;
        }

        .edit:hover {
            background: #218838;
        }

        .delete {
            background: #dc3545;
        }

        .delete:hover {
            background: #c82333;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .card h3 {
            color: #0d47a1;
            margin-bottom: 15px;
        }

        .card p {
            font-size: 28px;
            font-weight: bold;
            color: #333;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }

            body {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Bank Admin</h2>
        <ul>
            <li><a href="banking.php">Dashboard</a></li>
            <li><a href="customers.php">Customers</a></li>
            <li><a href="accounts.php">Accounts</a></li>
            <li><a href="branches.php">Branches</a></li>
            <li><a href="transactions.php">Transactions</a></li>
            <li><a href="loans.php">Loans</a></li>
            <li><a href="creditcards.php">Credit Cards</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Banking Management Dashboard</h1>
            <p>Welcome, Administrator</p>
        </div>

        <div class="cards">
            <?php foreach ($counts as $label => $value): ?>
                <div class="card">
                    <h3><?php echo htmlspecialchars($label); ?></h3>
                    <p><?php echo htmlspecialchars($value); ?></p>
                </div>
            <?php endforeach; ?>
        </div>

    </div>

</body>
</html>
