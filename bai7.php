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
<div class="title">CHÀO THEO GIỜ</div>
<div class="content">
<form method="post">
Giờ: <input type="text" name="gio"><br><br>
<input type="submit" name="btn" value="Chào">
</form>
<?php
if(isset($_POST["btn"])){
    $g=$_POST["gio"];
    if($g<11) echo "Chào buổi sáng";
    else if($g<16) echo "Chào buổi trưa";
	else if($g<18) echo "Chào buổi chiều";
    else echo "Chào buổi tối";
}
?>
</div>
</div>
</body>
</html>