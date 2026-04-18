<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông tin Sinh viên</title>
    <style>
        body {
            font-family: Arial;
            display: flex;
            justify-content: center;
            margin-top: 50px;
        }
        .box {
            border: 1px solid #ccc;
            padding: 20px;
            width: 300px;
            border-radius: 10px;
        }
        input {
            width: 100%;
            padding: 5px;
            margin: 5px 0;
        }
        button {
            padding: 5px 10px;
        }
        .msg {
            color: green;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="box">
    <h3>Thông tin Sinh viên</h3>

    <form method="POST">
        Mã số sinh viên:<br>
        <input type="text" name="mssv" placeholder="Nhập MSSV..."><br>

        Họ và tên:<br>
        <input type="text" name="hoten" placeholder="Nhập họ tên..."><br>

        <button type="submit">Gửi dữ liệu</button>
    </form>

    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $mssv = $_POST["mssv"];
            $hoten = $_POST["hoten"];

            if (!empty($mssv) && !empty($hoten)) {
                echo "<p class='msg'>Sinh viên: $hoten - MSSV: $mssv</p>";
            } else {
                echo "<p class='msg'>Vui lòng nhập đầy đủ thông tin!</p>";
            }
        }
    ?>

    <hr>
    <small>
        Thời gian hiện tại của Server: 
        <?php echo date("d/m/Y H:i:s"); ?>
    </small>
</div>

</body>
</html>