<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
.box{width:400px;margin:50px auto;border:1px solid #ccc}
.title{background:#2ca6a4;color:white;text-align:center;padding:10px}
.content{background:#cfe8e8;padding:20px}
</style>
</head>
<body>
<div class="box">
<div class="title">THI ĐẠI HỌC</div>
<div class="content">
<form method="post">
Toán: <input name="t"><br><br>
Lý: <input name="l"><br><br>
Hóa: <input name="h"><br><br>
Chuẩn: <input name="c"><br><br>
<input type="submit" name="btn" value="Xem">
</form>
<?php
if(isset($_POST["btn"])){
    $tong=$_POST["t"]+$_POST["l"]+$_POST["h"];
    echo "Tổng: $tong<br>";
    if($tong>=$_POST["c"] && $_POST["t"]>0 && $_POST["l"]>0 && $_POST["h"]>0)
        echo "Đậu";
    else echo "Rớt";
}
?>
</div>
</div>
</body>
</html>