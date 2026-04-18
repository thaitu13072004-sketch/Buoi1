<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
.box{width:450px;margin:50px auto;border:1px solid #ccc}
.title{background:#2ca6a4;color:white;text-align:center;padding:10px}
.content{background:#cfe8e8;padding:20px}
</style>
</head>
<body>
<div class="box">
<div class="title">TỔNG DÃY SỐ</div>
<div class="content">
<form method="post">
Nhập dãy (cách nhau dấu phẩy): <br>
<input type="text" name="day"><br><br>
<input type="submit" name="btn" value="Tính">
</form>

<?php
if(isset($_POST["btn"])){
    $arr = explode(",", $_POST["day"]);
    $tong = array_sum($arr);
    echo "Tổng: $tong";
}
?>
</div>
</div>
</body>
</html>