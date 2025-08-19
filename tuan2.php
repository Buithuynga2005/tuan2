<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tuần 1 - Bài Tập PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom right, #ffe6f0, #ffd6eb);
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header h1 {
            font-size: 26px;
            color: #c71585;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .back-button {
            display: inline-block;
            margin-bottom: 20px;
            background-color: #ff66b2;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .back-button:hover {
            background-color: #e58fbeff;
        }

        .task-list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .task-box {
            background-color: #fff0f5;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
            text-decoration: none;
            color: inherit;
        }

        .task-box:hover {
            transform: translateY(-5px);
            cursor: pointer;
        }

        .task-box h3 {
            color: #c71585;
            margin-top: 0;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 14px;
            color: #555;
            font-style: italic;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <a href="index.php" class="back-button">← Trang chủ</a>
        <h1>Tuần 2 - Bài Tập PHP</h1>
    </div>

    <div class="task-list">
        <a href="index2.php" class="task-box">
            <h3>Bài tập form: Tạo Form</h3>
            <p>Tạo form sử dụng 2 cách GET và POST.</p>
        </a>

       
        <!-- Thêm bài tập khác nếu có -->
    </div>

    <div class="footer">
        Các bài tập tuần 2 đang được cập nhật.
    </div>

</div>

</body>
</html>

