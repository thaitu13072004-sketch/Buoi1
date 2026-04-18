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
<div class="title">SẮP XẾP</div>
<div class="content">
<form method="post">
Dãy: <input name="day"><br><br>
<input type="submit" name="btn" value="Sắp xếp">
</form>

<?php
if(isset($_POST["btn"])){
    $a=explode(",",$_POST["day"]);
    sort($a);
    echo "Tăng: ".implode(",",$a)."<br>";
    rsort($a);
    echo "Giảm: ".implode(",",$a);
}
?>
</div>
</div>
</body>
</html>