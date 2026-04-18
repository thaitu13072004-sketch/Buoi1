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
<div class="title">PT BẬC 1</div>
<div class="content">
<form method="post">
a: <input name="a"><br><br>
b: <input name="b"><br><br>
<input type="submit" name="btn" value="Giải">
</form>
<?php
if(isset($_POST["btn"])){
    $a=$_POST["a"]; $b=$_POST["b"];
    if($a==0){
        if($b==0) echo "Vô số nghiệm";
        else echo "Vô nghiệm";
    } else echo "x = ".(-$b/$a);
}
?>
</div>
</div>
</body>
</html>