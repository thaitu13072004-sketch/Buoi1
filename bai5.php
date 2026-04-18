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
<div class="title">CẠNH HUYỀN</div>
<div class="content">
<form method="post">
a: <input type="text" name="a"><br><br>
b: <input type="text" name="b"><br><br>
<input type="submit" name="btn" value="Tính">
</form>
<?php
if(isset($_POST["btn"])){
    echo "Cạnh huyền: ".sqrt($_POST["a"]*$_POST["a"]+$_POST["b"]*$_POST["b"]);
}
?>
</div>
</div>
</body>
</html>