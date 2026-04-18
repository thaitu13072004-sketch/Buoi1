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
<div class="title">ÂM LỊCH</div>
<div class="content">
<form method="post">
Năm: <input name="y"><br><br>
<input type="submit" name="btn" value="Tính">
</form>

<?php
if(isset($_POST["btn"])){
$mang_can=["Quý","Giáp","Ất","Bính","Đinh","Mậu","Kỷ","Canh","Tân","Nhâm"];
$mang_chi=["Hợi","Tý","Sửu","Dần","Mão","Thìn","Tỵ","Ngọ","Mùi","Thân","Dậu","Tuất"];

$y=$_POST["y"]-3;
echo $mang_can[$y%10]." ".$mang_chi[$y%12];
}
?>
</div>
</div>
</body>
</html>