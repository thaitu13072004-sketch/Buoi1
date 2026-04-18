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
<div class="title">TÌM KIẾM</div>
<div class="content">
<form method="post">
Dãy: <input name="day"><br><br>
Tìm: <input name="x"><br><br>
<input type="submit" name="btn" value="Tìm">
</form>

<?php
if(isset($_POST["btn"])){
    $a=explode(",",$_POST["day"]);
    $x=$_POST["x"];
    $pos=array_search($x,$a);
    if($pos!==false) echo "Tìm thấy tại vị trí $pos";
    else echo "Không tìm thấy";
}
?>
</div>
</div>
</body>
</html>