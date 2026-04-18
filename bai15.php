<?php
function tao_mang($n){
    for($i=0;$i<$n;$i++) $a[]=rand(0,20);
    return $a;
}
?>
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
<div class="title">PHÁT SINH MẢNG</div>
<div class="content">
<form method="post">
Số phần tử: <input name="n"><br><br>
<input type="submit" name="btn" value="Tạo">
</form>

<?php
if(isset($_POST["btn"])){
    $a=tao_mang($_POST["n"]);
    echo "Mảng: ".implode(",",$a)."<br>";
    echo "Tổng: ".array_sum($a)."<br>";
    echo "Max: ".max($a)."<br>";
    echo "Min: ".min($a);
}
?>
</div>
</div>
</body>
</html>