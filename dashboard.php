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
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #eef2f7; }
        .container { max-width: 1200px; margin: 0 auto; padding: 30px; }
        .header { margin-bottom: 30px; }
        .header h1 { color: #0d47a1; }
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; }
        .card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 18px rgba(0,0,0,0.08); }
        .card h3 { margin: 0 0 10px; color: #0d47a1; }
        .card p { font-size: 2.2rem; margin: 0; }
        .links { margin-top: 25px; }
        .links a { display: inline-block; margin-right: 10px; margin-bottom: 10px; padding: 12px 18px; border-radius: 8px; text-decoration: none; color: white; background: #0d47a1; }
        .links a:hover { opacity: 0.92; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Bank Management Dashboard</h1>
            <p>Live counts from the database.</p>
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
