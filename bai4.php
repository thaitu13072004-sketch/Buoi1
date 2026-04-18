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
<div class="title">TIỀN ĐIỆN</div>
<div class="content">
<form method="post">
Cũ: <input type="text" name="cu"><br><br>
Mới: <input type="text" name="moi"><br><br>
Giá: <input type="text" name="gia" value="2000"><br><br>
<input type="submit" name="btn" value="Tính">
</form>
<?php
if(isset($_POST["btn"])){
    echo "Tiền: ".($_POST["moi"]-$_POST["cu"])*$_POST["gia"];
}
?>
</div>
</div>
</body>
</html>