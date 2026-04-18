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
<div class="title">DIỆN TÍCH HCN</div>
<div class="content">
<form method="post">
Dài: <input type="text" name="dai"><br><br>
Rộng: <input type="text" name="rong"><br><br>
<input type="submit" name="btn" value="Tính">
</form>
<?php
if(isset($_POST["btn"])){
    $dt = $_POST["dai"] * $_POST["rong"];
    echo "Diện tích: $dt";
}
?>
</div>
</div>
</body>
</html>