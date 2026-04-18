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
<div class="title">KẾT QUẢ</div>
<div class="content">
<form method="post">
HK1: <input type="text" name="hk1"><br><br>
HK2: <input type="text" name="hk2"><br><br>
<input type="submit" name="btn" value="Xem">
</form>
<?php
if(isset($_POST["btn"])){
    $dtb=($_POST["hk1"]+$_POST["hk2"]*2)/3;
    echo "ĐTB: $dtb<br>";
    echo ($dtb>=5)?"Lên lớp":"Ở lại";
}
?>
</div>
</div>
</body>
</html>