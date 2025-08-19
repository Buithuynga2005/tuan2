<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lập Trình Web - Trang Bài Tập</title>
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
        }

        .header h1 {
            font-size: 26px;
            margin-bottom: 6px;
            color: #c71585;
            font-weight: bold;
        }

        .header p {
            color: #555;
            font-size: 20px;
            margin-top: 0;
        }

        .week-section {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            gap: 20px;
        }

        .week-box {
            flex: 1;
            background-color: #fff0f5;
            border-radius: 15px;
            padding: 20px;
            position: relative;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
            text-decoration: none;
            color: inherit;
        }

        .week-box:hover {
            transform: translateY(-5px);
            cursor: pointer;
        }

        .week-box span {
            font-size: 22px;
            font-weight: bold;
            color: #e58fbe;
        }

        .week-box h3 {
            margin: 10px 0 5px;
            color: #e58fbeff;
        }

        .week-box p {
            font-size: 14px;
            color: #444;
        }

        .status {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: #4CAF50;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .status.pending {
            background-color: #ffd633;
            color: #333;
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
        <h1>HỌC PHẦN: LẬP TRÌNH WEB</h1>
        <p>Học kỳ 1 - Năm 2025 • Bùi Thị Thúy - CNTTD2023B</p>
    </div>

    <div class="week-section">
        <?php
        // Mảng các tuần
        $weeks = [
            [
                "id" => "01",
                "title" => "Tuần 1",
                "desc" => "Khởi đầu với các bài tập PHP cơ bản",
                "status" => "done",
                "link" => "tuan1.php"
            ],
            [
                "id" => "02",
                "title" => "Tuần 2",
                "desc" => "Sẽ cập nhật nội dung sớm",
                "status" => "pending",
                "link" => "tuan2.php"
            ],
            [
                "id" => "03",
                "title" => "Tuần 3",
                "desc" => "Nội dung sẽ được bổ sung",
                "status" => "pending",
                "link" => "tuan3.php"
            ]
        ];

        // In ra các box tuần
        foreach ($weeks as $week) {
            echo '<a href="'.$week['link'].'" class="week-box">';
            echo '<span>'.$week['id'].'</span>';

            if ($week['status'] == "done") {
                echo '<div class="status">HOÀN THÀNH</div>';
            } else {
                echo '<div class="status pending">SẮP CÓ</div>';
            }

            echo '<h3>'.$week['title'].'</h3>';
            echo '<p>'.$week['desc'].'</p>';
            echo '</a>';
        }
        ?>
    </div>

    <div class="footer">
        Các tuần học mới sẽ được cập nhật liên tục trong suốt học kỳ.
    </div>

</div>

</body>
</html>
