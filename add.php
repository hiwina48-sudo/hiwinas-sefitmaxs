<?php 
include 'db.php'; 

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $phone_number = $_POST['phone_number'];
  
    $chest = $_POST['chest'];
    $waist = $_POST['waist'];
    $shoulder = $_POST['shoulder'];
    $length = $_POST['length'];
    $sleeve_length = $_POST['sleeve_length'];
    $neck = $_POST['neck'];

   
    $sql_customer = "INSERT INTO customers (full_name, phone_number) VALUES ('$full_name', '$phone_number')";
    
    if ($conn->query($sql_customer) === TRUE) {
        $last_customer_id = $conn->insert_id; // አዲስ የተሰጠውን Customer ID ማግኘት
        

        $sql_measure = "INSERT INTO measurements (customer_id, chest, waist, shoulder, length, sleeve_length, neck) 
                        VALUES ('$last_customer_id', '$chest', '$waist', '$shoulder', '$length', '$sleeve_length', '$neck')";
        
        if ($conn->query($sql_measure) === TRUE) {
            $message = "<div class='alert success'>🎉 ደንበኛው እና የልብሱ ልክ በትክክል ተመዝግቧል!</div>";
        } else {
            $message = "<div class='alert error'>ስህተት (ልኬት): " . $conn->error . "</div>";
        }
    } else {
        $message = "<div class='alert error'>ስህተት (ደንበኛ): " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hiwinas SefitMax - ደንበኛ መመዝገቢያ</title>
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
            max-width: 700px;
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
        .section-title {
            font-size: 1.1rem;
            color: var(--gold);
            margin-top: 20px;
            margin-bottom: 10px;
            border-bottom: 1px solid #475569;
            padding-bottom: 5px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .grid-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-size: 0.9rem;
        }
        input {
            width: 100%;
            padding: 10px;
            background: var(--input-bg);
            border: 1px solid #475569;
            border-radius: 6px;
            color: #fff;
            box-sizing: border-box;
        }
        input:focus {
            outline: 2px solid var(--gold);
        }
        button {
            width: 100%;
            padding: 12px;
            background: var(--gold);
            border: none;
            color: #000;
            font-weight: bold;
            font-size: 1rem;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 20px;
            transition: 0.3s;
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
    </style>
</head>
<body>

<div class="container">
    <h2>Hiwinas SefitMax - አዲስ ደንበኛ እና ልኬት ማስገቢያ</h2>
    
    <?php echo $message; ?>

    <form action="" method="POST">
        <!-- የደንበኛ መረጃ -->
        <div class="section-title">የደንበኛ መሠረታዊ መረጃ</div>
        <div class="grid-2">
            <div class="form-group">
                <label>ሙሉ ስም</label>
                <input type="text" name="full_name" required placeholder="የደንበኛ ስም...">
            </div>
            <div class="form-group">
                <label>ስልክ ቁጥር</label>
                <input type="text" name="phone_number" required placeholder="09...">
            </div>
        </div>

        <!-- የልብስ ልኬቶች -->
        <div class="section-title">የልብስ ስፌት ልኬቶች (በኢንች)</div>
        <div class="grid-3">
            <div class="form-group">
                <label>ትከሻ (Shoulder)</label>
                <input type="number" step="0.01" name="shoulder" required placeholder="0.0">
            </div>
            <div class="form-group">
                <label>ደረት (Chest)</label>
                <input type="number" step="0.01" name="chest" required placeholder="0.0">
            </div>
            <div class="form-group">
                <label>ወገብ (Waist)</label>
                <input type="number" step="0.01" name="waist" required placeholder="0.0">
            </div>
        </div>

        <div class="grid-3">
            <div class="form-group">
                <label>ቁመት (Length)</label>
                <input type="number" step="0.01" name="length" required placeholder="0.0">
            </div>
            <div class="form-group">
                <label>የእጅ ቁመት (Sleeve)</label>
                <input type="number" step="0.01" name="sleeve_length" required placeholder="0.0">
            </div>
            <div class="form-group">
                <label>አንገት (Neck)</label>
                <input type="number" step="0.01" name="neck" required placeholder="0.0">
            </div>
        </div>

        <button type="submit">ደንበኛውን መዝግብ</button>
    </form>
</div>

</body>
</html>