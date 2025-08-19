<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Form GET - Thông tin sách</title>
    <style>
        body {
            background-color: #ffe6f2;
            font-family: Arial, sans-serif;
            text-align: center;
        }
        .container {
            background-color: #ffb6c1;
            border-radius: 15px;
            padding: 30px;
            margin: 50px auto;
            width: 450px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        input, button {
            margin: 8px;
            padding: 8px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        button {
            background-color: #ff69b4;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #dfadc8ff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Nhập thông tin sách (GET)</h2>
        <form method="get" action="">
            Tên sách: <input type="text" name="ten_sach"><br>
            Tác giả: <input type="text" name="tac_gia"><br>
            Nhà xuất bản: <input type="text" name="nha_xb"><br>
            Năm xuất bản: <input type="number" name="nam_xb"><br><br>
            <input type="submit" value="Gửi dữ liệu">
        </form>
        <br>
        <a href="index2.php"><button>Quay lại trang chính</button></a>

        <?php
        if (isset($_GET["ten_sach"])) {
            echo "<h3>Kết quả (GET):</h3>";
            echo "Tên sách: " . $_GET["ten_sach"] . "<br>";
            echo "Tác giả: " . $_GET["tac_gia"] . "<br>";
            echo "Nhà xuất bản: " . $_GET["nha_xb"] . "<br>";
            echo "Năm xuất bản: " . $_GET["nam_xb"] . "<br>";
        }
        ?>
    </div>
</body>
</html>
