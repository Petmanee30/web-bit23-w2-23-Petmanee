<<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คำนวณพื้นที่สี่เหลี่ยมคางหมู</title>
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
        h1 {
            color: #2c3e50;
            font-size: 1.2rem;
            margin-bottom: 25px;
            background: #eef2f3;
            padding: 10px 20px;
            border-radius: 20px;
            border: 1px solid #dcdde1;
        }
        form {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 420px;
        }
        h2 {
            margin-top: 0;
            color: #2c3e50;
            font-size: 1.3rem;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #57606f;
            margin-top: 15px;
        }
        input[type="number"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            font-size: 1rem;
            box-sizing: border-box;
            transition: border-color 0.2s;
        }
        input[type="number"]:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        input[type="submit"] {
            width: 100%;
            background-color: #3498db;
            color: white;
            border: none;
            padding: 14px;
            font-size: 1rem;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-top: 25px;
        }
        input[type="submit"]:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>

    <h1>งานที่ 2 เพชรมณี BIT.2/3 เลขที่ 23</h1>

    <form action="result.php" method="post">
        <h2>โปรแกรมคำนวณพื้นที่สี่เหลี่ยมคางหมู</h2>

        <label>ความยาวด้านคู่ขนานเส้นที่ 1:</label>
        <input type="number" name="side_a" step="any" required> <br><br>

        <label>ความยาวด้านคู่ขนานเส้นที่ 2:</label>
        <input type="number" name="side_b" step="any" required> <br><br>

        <label>ความสูง:</label>
        <input type="number" name="height" step="any" required> <br><br>

        <input type="submit" value="คำนวณ">
    </form>

</body>
</html>