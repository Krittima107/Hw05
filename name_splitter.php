<?php
$fullInput = "";
$title = "";     // ตัวแปรเก็บคำนำหน้า (รวมกันหลายอัน)
$firstName = ""; // ตัวแปรเก็บชื่อจริง
$lastName = "";  // ตัวแปรเก็บนามสกุล

// รายชื่อคำนำหน้า
$prefixes = [
    "ว่าที่ ร.ต.",
    "พล.ต.อ.",
    "พล.ต.ท.",
    "พล.ต.ต.",
    "พ.ต.อ.",
    "พ.ต.ท.",
    "พ.ต.ต.",
    "ร.ต.อ.",
    "ร.ต.ท.",
    "ร.ต.ต.",
    "ผศ.ดร.",
    "ศ.ดร.",
    "รศ.ดร.",
    "ดร.",
    "ผศ.",
    "รศ.",
    "ศ.",
    "ทพญ.",
    "นพ.",
    "พญ.",
    "นางสาว",
    "เด็กชาย",
    "เด็กหญิง",
    "ด.ช.",
    "ด.ญ.",
    "น.ส.",
    "ม.ร.ว.",
    "ม.ล.",
    "มรว.",
    "นาย",
    "นาง",
    "พระ",
    "สามเณร",
    "สว.",
    "ด.ต."
];

// 1. เรียงลำดับคำนำหน้าจาก ยาว -> สั้น (สำคัญมาก เพื่อป้องกันการตัดคำผิด เช่น นางสาว โดนตัดแค่ นาง)
usort($prefixes, function ($a, $b) {
    return mb_strlen($b) - mb_strlen($a);
});

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullInput = isset($_POST['fullName']) ? trim($_POST['fullName']) : "";

    if (!empty($fullInput)) {
        $tempName = $fullInput;
        $foundPrefix = true;

        // 2. วนลูปเช็คคำนำหน้าซ้ำๆ จนกว่าจะหาไม่เจอ (รองรับคำนำหน้าหลายชั้น)
        while ($foundPrefix) {
            $foundPrefix = false; // รีเซ็ตสถานะก่อนเริ่มรอบใหม่

            foreach ($prefixes as $p) {
                // เช็คว่า string ตอนนี้ ขึ้นต้นด้วยคำนำหน้านี้หรือไม่
                if (mb_strpos($tempName, $p) === 0) {
                    $title .= $p; // เก็บคำนำหน้าที่เจอต่อท้ายไปเรื่อยๆ

                    // ตัดคำนำหน้านั้นออกจากชื่อ
                    $tempName = mb_substr($tempName, mb_strlen($p));
                    $tempName = trim($tempName); // ตัดช่องว่างส่วนเกินออก (กรณีพิมพ์ ด.ช. ร.ต.ต. เว้นวรรค)

                    $foundPrefix = true; // บอกว่ารอบนี้เจอ ให้วนลูป while ต่อเผื่อมีอีก
                    break; // ออกจาก foreach เพื่อเริ่มเช็คคำนำหน้าชุดใหม่กับ string ที่เหลือ
                }
            }
        }

        // 3. แยกชื่อกับนามสกุล (รองรับนามสกุลที่มีเว้นวรรค)
        // ระเบิดข้อความด้วยช่องว่าง
        $parts = explode(' ', $tempName);

        // ก้อนแรกคือชื่อจริงเสมอ (ดึงออกและลบจาก array)
        $firstName = array_shift($parts);

        // ก้อนที่เหลือคือนามสกุล (เอามารวมกันด้วยช่องว่าง)
        $lastName = implode(' ', $parts);
    }
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>HW05: โปรแกรมแยกชื่อสกุล (Advanced)</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e2029, #232526);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #00d2ff;
            font-weight: 600;
            text-shadow: 0 0 10px rgba(0, 210, 255, 0.3);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #b8b8b8;
            font-size: 0.95rem;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px 15px;
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid #444;
            border-radius: 8px;
            color: #fff;
            font-size: 1rem;
            outline: none;
            transition: 0.3s;
            box-sizing: border-box;
        }

        input[type="text"]:focus {
            border-color: #00d2ff;
            box-shadow: 0 0 8px rgba(0, 210, 255, 0.2);
            background: rgba(0, 0, 0, 0.4);
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background: linear-gradient(90deg, #00d2ff, #3a7bd5);
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            margin-top: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 210, 255, 0.4);
        }

        .result-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .result-group {
            margin-bottom: 15px;
        }

        .result-input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #ffd700;
        }

        .hint {
            font-size: 0.8rem;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>โปรแกรมแยกส่วนชื่อ-สกุล</h2>

        <form method="post" action="">
            <div class="form-group">
                <label for="fullName">กรอกชื่อ-นามสกุล :</label>
                <input type="text" id="fullName" name="fullName" placeholder="เช่น ด.ช.ร.ต.ต.กฤติมา ทินจันทร์"
                    value="<?php echo htmlspecialchars($fullInput); ?>" required>
                <div class="hint">*รองรับคำนำหน้าซ้อนกันหลายชั้น</div>
            </div>

            <button type="submit" class="btn-submit">แยกชื่อ-สกุล</button>
        </form>

        <div class="result-section">
            <div class="form-group result-group">
                <label>คำนำหน้า:</label>
                <input type="text" class="result-input" readonly value="<?php echo $title; ?>">
            </div>

            <div class="form-group result-group">
                <label>ชื่อ:</label>
                <input type="text" class="result-input" readonly value="<?php echo $firstName; ?>">
            </div>

            <div class="form-group result-group">
                <label>นามสกุล:</label>
                <input type="text" class="result-input" readonly value="<?php echo $lastName; ?>">
            </div>
        </div>
    </div>

</body>

</html>