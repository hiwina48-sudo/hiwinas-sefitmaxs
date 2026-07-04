<?php
include 'db.php';

$sql = "SELECT c.customer_id, c.full_name, c.phone_number, 
               m.shoulder, m.chest, m.waist, m.length, m.sleeve_length, m.neck 
        FROM customers c
        LEFT JOIN measurements m ON c.customer_id = m.customer_id
        ORDER BY c.customer_id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hiwinas SefitMax - View Customers</title>
    <style>
        :root {
            --bg-color: #0f172a;
            --card-bg: #1e293b;
            --gold: #e2b04c;
            --text-color: #f8fafc;
            --table-border: #334155;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            padding: 30px;
        }
        .container {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            background: var(--card-bg);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            border-top: 5px solid var(--gold);
        }
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        h2 {
            color: var(--gold);
            margin: 0;
            font-weight: 600;
        }
        .add-btn {
            background: var(--gold);
            color: #000;
            text-decoration: none;
            padding: 10px 18px;
            font-weight: bold;
            border-radius: 6px;
            font-size: 0.9rem;
            text-transform: uppercase;
            transition: 0.3s;
        }
        .add-btn:hover {
            background: #cf9b34;
        }
        .table-responsive {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            text-align: left;
        }
        th, td {
            padding: 14px;
            border-bottom: 1px solid var(--table-border);
        }
        th {
            background-color: #0f172a;
            color: var(--gold);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        tr:hover {
            background-color: #24334d;
        }
        .no-data {
            text-align: center;
            padding: 20px;
            color: #94a3b8;
            font-style: italic;
        }
        .badge {
            background: #334155;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.85rem;
            color: #e2e8f0;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header-section">
        <h2>Hiwinas SefitMax - Customer Database</h2>
        <a href="add.php" class="add-btn">+ Add New Customer</a>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Phone Number</th>
                    <th>Shoulder</th>
                    <th>Chest</th>
                    <th>Waist</th>
                    <th>Length</th>
                    <th>Sleeve</th>
                    <th>Neck</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td><span class='badge'>#" . $row["customer_id"] . "</span></td>";
                        echo "<td><strong>" . htmlspecialchars($row["full_name"]) . "</strong></td>";
                        echo "<td>" . htmlspecialchars($row["phone_number"]) . "</td>";
                        echo "<td>" . ($row["shoulder"] ? $row["shoulder"] . '"' : '-') . "</td>";
                        echo "<td>" . ($row["chest"] ? $row["chest"] . '"' : '-') . "</td>";
                        echo "<td>" . ($row["waist"] ? $row["waist"] . '"' : '-') . "</td>";
                        echo "<td>" . ($row["length"] ? $row["length"] . '"' : '-') . "</td>";
                        echo "<td>" . ($row["sleeve_length"] ? $row["sleeve_length"] . '"' : '-') . "</td>";
                        echo "<td>" . ($row["neck"] ? $row["neck"] . '"' : '-') . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='9' class='no-data'>No customers found in the database.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>