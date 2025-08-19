<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Trang chính</title>
    <style>
        body {
            background-color: #ffe6f2;
            font-family: Arial, sans-serif;
            text-align: center;
        }
        .info {
            font-family: "Times New Roman", serif;
            font-size: 20px;
            margin-top: 40px;
            margin-bottom: 30px;
        }
        .info h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }
        .container {
            background-color: #ffb6c1;
            border-radius: 15px;
            padding: 30px;
            margin: 0 auto;
            width: 450px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        h2 {
            margin-bottom: 20px;
        }
        button {
            padding: 10px 20px;
            margin: 25px;
            border: none;
            border-radius: 10px;
            background-color: #ff66b2;
            color: white;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #d19ab4ff;
        }
        /* nút trang chủ */
        .home-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 25px;
            border-radius: 15px;
            background-color: #ffe6f0;
            color: white;
            text-decoration: none;
            font-size: 18px;
        }
        .home-btn:hover {
            background-color: #d09bb8ff;
        }
    </style>
</head>
<body>
    <div class="info">
        <h1>LẬP TRÌNH WEB</h1>
        Bùi Thị Thúy - CNTTD2023B <br>
        Bài tập buổi 2
    </div>

    <div class="container">
        <h2>Chọn phương thức nhập dữ liệu</h2>
        <a href="form_get.php"><button>Form GET</button></a>
        <a href="form_post.php"><button>Form POST</button></a>
    </div>
  <a href="tuan2.php"><button>Quay lại trang chính</button></a>
</body>
</html>
