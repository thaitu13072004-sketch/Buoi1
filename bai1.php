<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>IN LỜI CHÀO</title>
    <style>
        body {
            font-family: Arial;
        }

        .box {
            width: 400px;
            margin: 50px auto;
            border: 1px solid #ccc;
        }

        .title {
            background: #2ca6a4;
            color: white;
            text-align: center;
            padding: 10px;
            font-weight: bold;
        }

        .content {
            background: #cfe8e8;
            padding: 20px;
        }

        input[type="text"] {
            padding: 5px;
            width: 200px;
        }

        input[type="submit"] {
            margin-top: 10px;
            padding: 5px 15px;
        }

        .result {
            margin-top: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="box">
    <div class="title">IN LỜI CHÀO</div>

    <div class="content">
        <form method="post">
            Họ tên của bạn:
            <input type="text" name="ten"><br>

            <input type="submit" name="btn" value="Chào">
        </form>

        <div class="result">
            <?php
            if(isset($_POST["btn"])) {
                $ten = $_POST["ten"];
                echo "Chào bạn, $ten";
            }
            ?>
        </div>
    </div>
</div>

</body>
</html>