<?php
$tableResult = "";
$sumResult = "";

if (isset($_POST['show_table'])) {
    $number = (int)$_POST['number'];

    $tableResult .= "<div class='table-title'>สูตรคูณแม่ $number</div>";
    $tableResult .= "<div class='result-box'>";

    for ($i = 1; $i <= 12; $i++) {
        $result = $number * $i;
        $tableResult .= "<div class='table-item'><span>$number × $i</span> <strong>$result</strong></div>";
    }

    $tableResult .= "</div>";
}

if (isset($_POST['sum_numbers'])) {
    $num1 = (float)$_POST['num1'];
    $num2 = (float)$_POST['num2'];
    $sum = $num1 + $num2;

    $sumResult = "<div class='result-box sum-result'><span>ผลลัพธ์:</span> <strong>$num1 + $num2 = $sum</strong></div>";
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minimal PHP Tools</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Prompt', sans-serif;
        }

        body {
            background-color: #f8fafc;
            color: #0f172a;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
        }

        .container {
            width: 100%;
            max-width: 800px;
        }

        .title {
            text-align: center;
            color: #0f172a;
            font-size: 1.75rem;
            font-weight: 600;
            margin-bottom: 32px;
            letter-spacing: -0.02em;
        }

        .wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            transition: border-color 0.2s ease;
        }

        .card:hover {
            border-color: #cbd5e1;
        }

        h2 {
            color: #1e293b;
            font-size: 1.1rem;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .input-box {
            margin-bottom: 12px;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            color: #0f172a;
            outline: none;
            transition: all 0.2s ease;
        }

        input::placeholder {
            color: #94a3b8;
        }

        input:focus {
            background: #ffffff;
            border-color: #0f172a;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: #0f172a;
            color: #ffffff;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        button:hover {
            background: #334155;
        }

        .result-box {
            margin-top: 20px;
            padding: 16px;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 10px;
            max-height: 240px;
            overflow-y: auto;
        }

        .table-title {
            color: #0f172a;
            font-weight: 600;
            margin-top: 20px;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .table-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 14px;
            color: #475569;
            border-bottom: 1px solid #e2e8f0;
        }

        .table-item:last-child {
            border-bottom: none;
        }

        .table-item strong {
            color: #0f172a;
            font-weight: 600;
        }

        .sum-result {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #475569;
            font-size: 14px;
        }

        .sum-result strong {
            color: #0f172a;
            font-size: 15px;
            font-weight: 600;
        }

        @media (max-width: 640px) {
            .wrapper {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1 class="title">Web Utilities</h1>

    <div class="wrapper">
        <!-- การ์ดที่ 1: สูตรคูณ -->
        <div class="card">
            <h2>โปรแกรมสูตรคูณ</h2>
            <form method="post">
                <div class="input-box">
                    <input type="number" name="number" placeholder="กรอกแม่สูตรคูณ (เช่น 2)" required>
                </div>
                <button type="submit" name="show_table">คำนวณสูตรคูณ</button>
            </form>
            <?php echo $tableResult; ?>
        </div>

        <!-- การ์ดที่ 2: บวกเลข -->
        <div class="card">
            <h2>โปรแกรมบวกเลข</h2>
            <form method="post">
                <div class="input-box">
                    <input type="number" name="num1" step="any" placeholder="ตัวเลขที่ 1" required>
                </div>
                <div class="input-box">
                    <input type="number" name="num2" step="any" placeholder="ตัวเลขที่ 2" required>
                </div>
                <button type="submit" name="sum_numbers">คำนวณผลบวก</button>
            </form>
            <?php echo $sumResult; ?>
        </div>
    </div>
</div>

</body>
</html>
