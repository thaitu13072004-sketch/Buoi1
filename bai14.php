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
<div class="title">GIỎ HOA</div>
<div class="content">
<form method="post">
Tên hoa: <input name="hoa"><br><br>
Giỏ hoa:<br>
<textarea name="gio" rows="4" cols="40"></textarea><br><br>
<input type="submit" name="btn" value="Thêm">
</form>

<?php
if(isset($_POST["btn"])){
    $hoa=$_POST["hoa"];
    $gio=explode(",",$_POST["gio"]);

    if(in_array($hoa,$gio)){
        echo "Đã có hoa";
    } else {
        $gio[]=$hoa;
    }
    echo "<br>Giỏ: ".implode(",",$gio);
}
?>
</div>
</div>
</body>
</html>