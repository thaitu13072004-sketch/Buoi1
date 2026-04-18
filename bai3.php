<?php define("PI", 3.14); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        .box { width: 400px; margin: 50px auto; border: 1px solid #ccc; }
        .title { background: #2ca6a4; color: white; text-align: center; padding: 10px; }
        .content { background: #cfe8e8; padding: 20px; }
    </style>
</head>
<body>
<div class="box">
    <div class="title">HÌNH TRÒN</div>
    <div class="content">
        <form method="post">
            Bán kính: <input type="text" name="r" value="<?php echo isset($_POST['r']) ? $_POST['r'] : ''; ?>"><br><br>
            <input type="submit" name="btn" value="Tính">
        </form>
        <?php
        if (isset($_POST["btn"]) && is_numeric($_POST["r"])) {
            $r = $_POST["r"];
         
            echo "Diện Tích: " . (PI * $r * $r) . "<br>";
            echo "Chu Vi: " . (2 * PI * $r);
        }
        ?>
    </div>
</div>
</body>
</html>