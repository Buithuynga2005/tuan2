<?php require 'tinh.php'; ?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Phép tính trên hai số</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom right, #ffe6f0, #ffd6eb);
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 500px;
            margin: 60px auto;
            background-color: #fff0f5;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        h2 {
            color: #c71585;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }

        input[type="number"] {
            padding: 6px;
            width: 150px;
            margin-top: 5px;
        }

        input[type="submit"] {
            margin-top: 20px;
            padding: 8px 20px;
            background-color: #ff66b2;
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 20px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #e055a1;
        }

        .result {
            margin-top: 30px;
            background-color: #ffe0ec;
            padding: 15px;
            border-radius: 10px;
            color: #333;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>PHÉP TÍNH TRÊN HAI SỐ</h2>

    <form method="post">
        <label>Chọn phép tính:</label>
        <input type="radio" name="pheptinh" value="cong" checked> Cộng
        <input type="radio" name="pheptinh" value="tru"> Trừ
        <input type="radio" name="pheptinh" value="nhan"> Nhân
        <input type="radio" name="pheptinh" value="chia"> Chia
        <input type="radio" name="pheptinh" value="nguyento"> Nguyên tố
        <input type="radio" name="pheptinh" value="chanle"> Chẵn/lẻ

        <label>Số thứ nhất:</label>
        <input type="number" name="so1" required>

        <label>Số thứ hai:</label>
        <input type="number" name="so2">

        <br>
        <input type="submit" name="submit" value="Tính">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $a = (int)$_POST['so1'];
        $b = isset($_POST['so2']) ? (int)$_POST['so2'] : 0;
        $pheptinh = $_POST['pheptinh'];

        echo '<div class="result">';
        echo "<h3>KẾT QUẢ:</h3>";
        echo "Chọn phép tính: <strong>" . ucfirst($pheptinh) . "</strong><br>";
        echo "Số 1: $a<br>";

        if (in_array($pheptinh, ['cong', 'tru', 'nhan', 'chia'])) {
            echo "Số 2: $b<br>";
        }

        echo "Kết quả: ";
        switch ($pheptinh) {
            case 'cong':
                echo tong($a, $b);
                break;
            case 'tru':
                echo hieu($a, $b);
                break;
            case 'nhan':
                echo tich($a, $b);
                break;
            case 'chia':
                echo thuong($a, $b);
                break;
            case 'nguyento':
                echo laSoNguyenTo($a) ? "$a là số nguyên tố" : "$a không phải là số nguyên tố";
                break;
            case 'chanle':
                echo laSoChan($a) ? "$a là số chẵn" : "$a là số lẻ";
                break;
            default:
                echo "Phép tính không hợp lệ";
        }
        echo '</div>';
    }
    ?>
</div>

</body>
</html>
