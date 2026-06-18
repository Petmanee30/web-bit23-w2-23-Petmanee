<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลการคำนวณ</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            margin: 0;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 450px;
        }
        h1 {
            margin-top: 0;
            color: #2c3e50;
            font-size: 1.4rem;
            border-bottom: 2px solid #2ecc71;
            padding-bottom: 12px;
            margin-bottom: 25px;
            text-align: center;
        }
        p {
            background-color: #f8f9fa;
            padding: 12px 15px;
            border-radius: 6px;
            margin: 10px 0;
            font-size: 1rem;
            color: #4b5563;
            border-left: 4px solid #3498db;
        }
        h3 {
            background-color: #e8f8f5;
            border: 2px dashed #2ecc71;
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0 15px 0;
            text-align: center;
            color: #27ae60;
            font-size: 1.2rem;
        }
        br {
            display: none; /* ซ่อนแบล็ก br เดิมเพื่อใช้ระยะห่างจาก CSS แทน */
        }
        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.2s;
        }
        a:hover {
            color: #2980b9;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>ผลการคำนวณพื้นที่สี่เหลี่ยมคางหมู</h1>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // รับค่ามาจากฟอร์ม index.php
            $side_a = $_POST['side_a'];
            $side_b = $_POST['side_b'];
            $height = $_POST['height'];

            // คำนวณพื้นที่ตามสูตร (ด้านขนานบวกกัน) * สูง / 2
            $area = (($side_a + $side_b) * $height) / 2;

            // แสดงผลลัพธ์
            echo "<p>ด้านคู่ขนานเส้นที่ 1 = " . $side_a . "</p>";
            echo "<p>ด้านคู่ขนานเส้นที่ 2 = " . $side_b . "</p>";
            echo "<p>ความสูง = " . $height . "</p>";
            echo "<h3>พื้นที่สี่เหลี่ยมคางหมูที่คำนวณได้คือ: " . $area . " ตารางหน่วย</h3>";
        }
        ?>

        <br>
        <a href="index.php">กลับไปหน้าคำนวณ</a>
    </div>

</body>
</html>