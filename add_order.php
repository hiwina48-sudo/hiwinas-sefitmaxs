<?php 
include 'db.php'; 

$message = "";

$customers_sql = "SELECT customer_id, full_name, phone_number FROM customers ORDER BY full_name ASC";
$customers_result = $conn->query($customers_sql);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_id = $_POST['customer_id'];
    $cloth_type = $_POST['cloth_type'];
    $total_price = $_POST['total_price'];
    $deposit_paid = $_POST['deposit_paid'];
    $order_date = $_POST['order_date'];
    $delivery_date = $_POST['delivery_date'];
    $order_status = "Ordered"; 

    $sql_order = "INSERT INTO orders (customer_id, cloth_type, order_status, total_price, deposit_paid, order_date, delivery_date) 
                  VALUES ('$customer_id', '$cloth_type', '$order_status', '$total_price', '$deposit_paid', '$order_date', '$delivery_date')";
    
    if ($conn->query($sql_order) === TRUE) {
        $message = "<div class='alert success'>🎉 Order registered successfully!</div>";
    } else {
        $message = "<div class='alert error'>Error registering order: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hiwinas SefitMax - Add Order</title>
    <style>
        :root {
            --bg-color: #0f172a;
            --card-bg: #1e293b;
            --gold: #e2b04c;
            --text-color: #f8fafc;
            --input-bg: #334155;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
        }
        .container {
            width: 100%;
            max-width: 600px;
            background: var(--card-bg);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            border-top: 5px solid var(--gold);
        }
        h2 {
            color: var(--gold);
            text-align: center;
            margin-bottom: 25px;
            font-weight: 600;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-size: 0.9rem;
            color: #94a3b8;
        }
        input, select {
            width: 100%;
            padding: 11px;
            background: var(--input-bg);
            border: 1px solid #475569;
            border-radius: 6px;
            color: #fff;
            box-sizing: border-box;
            font-size: 0.95rem;
        }
        input:focus, select:focus {
            outline: 2px solid var(--gold);
            background: #1e293b;
        }
        select option {
            background: var(--card-bg);
            color: #fff;
        }
        button {
            width: 100%;
            padding: 14px;
            background: var(--gold);
            border: none;
            color: #000;
            font-weight: bold;
            font-size: 1rem;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 20px;
            transition: 0.3s;
            text-transform: uppercase;
        }
        button:hover {
            background: #cf9b34;
        }
        .alert {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
        }
        .success { background: #10b981; color: #fff; }
        .error { background: #ef4444; color: #fff; }
        .nav-links {
            text-align: center;
            margin-top: 20px;
        }
        .nav-links a {
            color: var(--gold);
            text-decoration: none;
            font-size: 0.9rem;
            margin: 0 10px;
        }
        .nav-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Hiwinas SefitMax - Add New Order</h2>
    
    <?php echo $message; ?>

    <form action="" method="POST">
        
        <div class="form-group">
            <label>Select Customer (Must be registered first)</label>
            <select name="customer_id" required>
                <option value="">-- Choose a Customer --</option>
                <?php
                if ($customers_result->num_rows > 0) {
                    while($row = $customers_result->fetch_assoc()) {
                        echo "<option value='" . $row['customer_id'] . "'>" . htmlspecialchars($row['full_name']) . " (" . htmlspecialchars($row['phone_number']) . ")</option>";
                    }
                } else {
                    echo "<option value=''>No customers found. Please add a customer first.</option>";
                }
                ?>
            </select>
        </div>


        <div class="form-group">
            <label>Cloth Type / Style</label>
            <input type="text" name="cloth_type" required placeholder="e.g., Traditional Dress, Suit, Shirt...">
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label>Total Price (ETB)</label>
                <input type="number" step="0.01" name="total_price" required placeholder="0.00">
            </div>
            <div class="form-group">
                <label>Deposit Paid (ETB)</label>
                <input type="number" step="0.01" name="deposit_paid" required placeholder="0.00">
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label>Order Date</label>
                <input type="date" name="order_date" required value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group">
                <label>Delivery / Due Date</label>
                <input type="date" name="delivery_date" required>
            </div>
        </div>

        <button type="submit">Create Order</button>
    </form>

    <div class="nav-links">
        <a href="add.php">Add New Customer</a> | 
        <a href="view.php">View Customers</a>
    </div>
</div>

</body>
</html>