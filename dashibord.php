<?php
include 'db.php';

$customer_count_query = "SELECT COUNT(*) as total_customers FROM customers";
$customer_count_result = $conn->query($customer_count_query);
$total_customers = $customer_count_result->fetch_assoc()['total_customers'];

$order_count_query = "SELECT COUNT(*) as total_orders FROM orders";
$order_count_result = $conn->query($order_count_query);
$total_orders = $order_count_result->fetch_assoc()['total_orders'];

$revenue_query = "SELECT SUM(deposit_paid) as total_revenue FROM orders";
$revenue_result = $conn->query($revenue_query);
$total_revenue = $revenue_result->fetch_assoc()['total_revenue'] ?? 0;

$recent_orders_query = "SELECT o.order_id, c.full_name, o.cloth_type, o.order_status, o.delivery_date 
                        FROM orders o 
                        JOIN customers c ON o.customer_id = c.customer_id 
                        ORDER BY o.order_id DESC LIMIT 5";
$recent_orders_result = $conn->query($recent_orders_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hiwinas SefitMax - Dashboard</title>
    <style>
        :root {
            --bg-color: #0f172a;
            --card-bg: #1e293b;
            --gold: #e2b04c;
            --text-color: #f8fafc;
            --border-color: #334155;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            padding: 0;
            display: flex;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            background: var(--card-bg);
            position: fixed;
            border-right: 1px solid var(--border-color);
            padding: 20px;
            box-sizing: border-box;
        }
        .sidebar h1 {
            color: var(--gold);
            font-size: 1.5rem;
            text-align: center;
            margin-bottom: 40px;
        }
        .sidebar a {
            display: block;
            color: #94a3b8;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 10px;
            font-weight: 500;
            transition: 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background: var(--gold);
            color: #000;
        }
    
        .main-content {
            margin-left: 260px;
            padding: 40px;
            width: calc(100% - 260px);
            box-sizing: border-box;
        }
        .header {
            margin-bottom: 30px;
        }
        .header h2 {
            color: var(--gold);
            margin: 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }
        .card {
            background: var(--card-bg);
            padding: 25px;
            border-radius: 12px;
            border-left: 4px solid var(--gold);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .card h3 {
            margin: 0;
            font-size: 0.9rem;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .card .number {
            font-size: 2rem;
            font-weight: bold;
            color: #fff;
            margin-top: 10px;
        }
     
        .recent-section {
            background: var(--card-bg);
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .recent-section h3 {
            color: var(--gold);
            margin-top: 0;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid var(--border-color);
        }
        th {
            background: #0f172a;
            color: var(--gold);
            font-size: 0.85rem;
            text-transform: uppercase;
        }
        tr:hover {
            background: #24334d;
        }
        .status-badge {
            background: #e2b04c33;
            color: var(--gold);
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h1>Hiwinas SefitMax</h1>
    <a href="dashibord.php" class="active">Dashboard</a>
    <a href="add.php">Add Customer</a>
    <a href="view.php">View Customers</a>
    <a href="add.php">Add New Order</a>
</div>

<div class="main-content">
    <div class="header">
        <h2>Welcome to Hiwinas SefitMax Dashboard</h2>
        <p style="color: #94a3b8; margin: 5px 0 0 0;">Overview of your fashion design business metrics.</p>
    </div>

    <div class="stats-grid">
        <div class="card">
            <h3>Total Customers</h3>
            <div class="number"><?php echo $total_customers; ?></div>
        </div>
        <div class="card">
            <h3>Total Orders</h3>
            <div class="number"><?php echo $total_orders; ?></div>
        </div>
        <div class="card">
            <h3>Total Revenue (Deposits)</h3>
            <div class="number"><?php echo number_format($total_revenue, 2); ?> ETB</div>
        </div>
    </div>
    
    <div class="recent-section">
        <h3>Recent Orders</h3>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Cloth Type</th>
                    <th>Status</th>
                    <th>Delivery Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($recent_orders_result->num_rows > 0) {
                    while($row = $recent_orders_result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>#" . $row['order_id'] . "</td>";
                        echo "<td><strong>" . htmlspecialchars($row['full_name']) . "</strong></td>";
                        echo "<td>" . htmlspecialchars($row['cloth_type']) . "</td>";
                        echo "<td><span class='status-badge'>" . $row['order_status'] . "</span></td>";
                        echo "<td>" . $row['delivery_date'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center; color:#94a3b8;'>No recent orders found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>