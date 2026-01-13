<?php
$fullInput = "";
$title = "";
$firstName = "";
$lastName = "";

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
    "ดร.",
    "ผศ.",
    "รศ.",
    "ศ.",
    "นาย",
    "นาง",
    "พระ",
    "สามเณร",
    "สว.",
    "ด.ต.",
    "มรว."
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullInput = isset($_POST['fullName']) ? trim($_POST['fullName']) : "";

    if (!empty($fullInput)) {
        $tempName = $fullInput;

        foreach ($prefixes as $p) {
            if (mb_strpos($tempName, $p) === 0) {
                $title = $p;
                $tempName = mb_substr($tempName, mb_strlen($p));
                $tempName = trim($tempName);
                break;
            }
        }

        $parts = explode(' ', $tempName);

        $firstName = array_shift($parts);

        $lastName = implode(' ', $parts);
    }
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>HW05: โปรแกรมแยกชื่อสกุล</title>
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
    </style>
</head>

<body>

    <div class="container">
        <h2>โปรแกรมแยกส่วนชื่อ-สกุล</h2>

        <form method="post" action="">
            <div class="form-group">
                <label for="fullName">กรอกชื่อ-นามสกุล (แบบเต็ม):</label>
                <input type="text" id="fullName" name="fullName" placeholder="เช่น นายสมชาย ใจดี หรือ ผศ.ดร.มานะ ณ กลาง"
                    value="<?php echo htmlspecialchars($fullInput); ?>" required>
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