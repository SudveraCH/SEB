<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โปรแกรมคำนวณพื้นที่สามเหลี่ยม</title>
    <style>
        body {
            font-family: 'ChulaCharasNew', 'Sarabun', 'Tahoma', sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .card {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            max-width: 420px;
            width: 100%;
            text-align: center;
        }
        h2 {
            color: #1a1a1a;
            margin-bottom: 5px;
        }
        .formula {
            color: #666;
            font-size: 14px;
            margin-bottom: 25px;
        }
        /* ส่วนแสดงภาพประกอบแบบนิ่ง (Static Diagram) */
        .diagram-container {
            background-color: #f8f9fa;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 25px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .diagram-img {
            max-width: 100%;
            height: 160px;
            object-fit: contain;
        }
        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #4a5568;
        }
        input[type="number"] {
            width: 100%;
            padding: 12px;
            box-sizing: border-box;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.2s;
        }
        input[type="number"]:focus {
            border-color: #3b82f6;
            outline: none;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        button:hover {
            background-color: #1d4ed8;
        }
        .result-box {
            margin-top: 25px;
            padding: 20px;
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 12px;
            text-align: left;
        }
        .result-title {
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 8px;
            font-size: 18px;
            border-bottom: 2px solid #dbeafe;
            padding-bottom: 5px;
        }
        .result-text {
            color: #1e293b;
            font-size: 16px;
            line-height: 1.6;
        }
    </style>
</head>
<body>

    <div class="card">
        <h2>คำนวณพื้นที่สามเหลี่ยม</h2>
        <div class="formula">สูตร: ½ × ฐาน × สูง</div>

        <!-- 1. ส่วนภาพนิ่งไดอะแกรม (Static Diagram) ชี้ตำแหน่งฐานและสูง -->
        <div class="diagram-container">
            <svg xmlns="http://w3.org" viewBox="0 0 300 180" class="diagram-img">
                <!-- เส้นประส่วนสูง -->
                <line x1="120" y1="30" x2="120" y2="150" stroke="#ef4444" stroke-width="2" stroke-dasharray="5,5" />
                <!-- สัญลักษณ์ฉาก -->
                <path d="M 120 140 L 130 140 L 130 150" fill="none" stroke="#ef4444" stroke-width="1.5" />
                <!-- รูปสามเหลี่ยม -->
                <polygon points="120,30 40,150 260,150" fill="#e2e8f0" stroke="#334155" stroke-width="3" stroke-linejoin="round" />
                
                <!-- ตัวอักษรกำกับส่วนสูง (Height) -->
                <text x="95" y="95" fill="#ef4444" font-weight="bold" font-size="14">สูง (Height)</text>
                <!-- ตัวอักษรกำกับส่วนฐาน (Base) -->
                <text x="125" y="170" fill="#2563eb" font-weight="bold" font-size="14">ฐาน (Base)</text>
                <!-- เส้นลูกศรชี้ฐาน -->
                <path d="M 40 158 L 260 158" stroke="#2563eb" stroke-width="1.5" marker-start="url(#arrow)" marker-end="url(#arrow)" />
            </svg>
        </div>

        <!-- 2. ฟอร์มกรอกข้อมูล -->
        <form method="POST" action="">
            <div class="input-group">
                <label for="base">📐 ความยาวฐาน (Base):</label>
                <input type="number" id="base" name="base" step="any" min="0" placeholder="ตัวอย่าง: 10" required 
                       value="<?php echo isset($_POST['base']) ? htmlspecialchars($_POST['base']) : ''; ?>">
            </div>
            <div class="input-group">
                <label for="height">📏 ความสูง (Height):</label>
                <input type="number" id="height" name="height" step="any" min="0" placeholder="ตัวอย่าง: 15" required
                       value="<?php echo isset($_POST['height']) ? htmlspecialchars($_POST['height']) : ''; ?>">
            </div>
            <button type="submit">เริ่มคำนวณพื้นที่</button>
        </form>

        <!-- 3. ส่วนแสดงผลลัพธ์ PHP -->
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // รับค่าและกรองข้อมูลความปลอดภัยเบื้องต้น
            $base = floatval($_POST['base']);
            $height = floatval($_POST['height']);
            
            // คำนวณตามสูตร
            $area = 0.5 * $base * $height;

            // แสดงกล่องผลลัพธ์
            echo "<div class='result-box'>";
            echo "<div class='result-title'>🎉 ผลการคำนวณ</div>";
            echo "<div class='result-text'>";
            echo "• ความยาวฐาน = " . number_format($base, 2) . "<br>";
            echo "• ความสูง = " . number_format($height, 2) . "<br>";
            echo "• <b>พื้นที่สามเหลี่ยม = " . number_format($area, 2) . " ตารางหน่วย</b>";
            echo "</div>";
            echo "</div>";
        }
        ?>
    </div>

</body>
</html>
