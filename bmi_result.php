<?php
// ===== Function คำนวณ BMI =====
function calculateBMI($weight, $height_cm) {
    $height_m = $height_cm / 100;
    return $weight / ($height_m * $height_m);
}

// ===== Function แปลผล BMI =====
function bmiResult($bmi) {
    if ($bmi < 18.5) {
        return "ผอม";
    } elseif ($bmi < 23) {
        return "ปกติ";
    } elseif ($bmi < 25) {
        return "ท้วม";
    } elseif ($bmi < 30) {
        return "อ้วน";
    } else {
        return "อ้วนมาก";
    }
}

// ===== รับค่าจากฟอร์ม (POST) =====
$fullname  = $_POST['fullname'];
$birthdate = $_POST['birthdate'];
$age       = $_POST['age'];
$weight    = $_POST['weight'];
$height    = $_POST['height'];

$bmi = calculateBMI($weight, $height);
$result = bmiResult($bmi);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ผลการคำนวณ BMI</title>
    <style>
        body { font-family: Tahoma; background: #f95d93ff; }
        .box {
            width: 400px;
            margin: 50px auto;
            padding: 20px;
            background: #a9edf3ff;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>ผลการคำนวณ BMI</h2>

    ชื่อ - สกุล: <?= $fullname ?><br>
    วันเกิด: <?= $birthdate ?><br>
    อายุ: <?= $age ?> ปี<br>
    น้ำหนัก: <?= $weight ?> กก.<br>
    ส่วนสูง: <?= $height ?> ซม.<br>
    <hr>
    ค่า BMI: <?= number_format($bmi, 2) ?><br>
    แปลผลค่า BMI: <?= $result ?>

    <br><br>
    <a href="bmi_form.php">กลับหน้าฟอร์ม</a>
</div>

</body>
</html>
