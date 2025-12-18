<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>คำนวณ BMI</title>
    <style>
        body { font-family: Tahoma; background: #f95d93ff; }
        .box {
            width: 410px;
            margin: 40px auto;
            padding: 20px;
            background: #a9edf3ff;
            border-radius: 8px;
        }
        input, button {
            width: 90%;
            padding: 7px;
            margin: 6px 0;
        }

        /* ===== เอาปุ่มลูกศรของ number ออก ===== */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type=number] {
            -moz-appearance: textfield;
        }

        /* ===== เอาปุ่มปฏิทินของ date ออก ===== */
        input[type=date]::-webkit-calendar-picker-indicator {
            display: none;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>ประมวลผลดัชนีมวลกาย</h2>

    <form action="bmi_result.php" method="post">
        ชื่อ - สกุล:
        <input type="text" name="fullname" required>

        วันเดือนปีเกิด:
        <input type="date" name="birthdate" required>

        อายุ:
        <input type="number" name="age" required>

        น้ำหนัก (กิโลกรัม):
        <input type="number" step="0.1" name="weight" required>

        ส่วนสูง (เซนติเมตร):
        <input type="number" step="0.1" name="height" required>

        <button type="submit">Submit</button>
        <button type="reset">Clear</button>
    </form>
</div>

</body>
</html>
