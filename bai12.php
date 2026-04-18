<?php
function nam_nhuan($y){
    return ($y%400==0 || ($y%4==0 && $y%100!=0));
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
<div class="title">NĂM NHUẬN</div>
<div class="content">
<form method="post">
Nhập năm: <input name="y"><br><br>
<input type="submit" name="btn" value="Tìm">
</form>

<?php
if(isset($_POST["btn"])){
    $y=$_POST["y"];
    $kq="";
    foreach(range(2000,$y) as $year){
        if(nam_nhuan($year)) $kq.="$year ";
    }
    echo $kq==""?"Không có":"$kq là năm nhuận";
}
?>
</div>
</div>
</body>
</html>