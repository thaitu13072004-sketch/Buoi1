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
<div class="title">THAY THẾ</div>
<div class="content">
<form method="post">
Dãy: <input name="day"><br><br>
Cũ: <input name="cu"><br><br>
Mới: <input name="moi"><br><br>
<input type="submit" name="btn" value="Thay">
</form>

<?php
if(isset($_POST["btn"])){
    $a=explode(",",$_POST["day"]);
    for($i=0;$i<count($a);$i++){
        if($a[$i]==$_POST["cu"]) $a[$i]=$_POST["moi"];
    }
    echo implode(",",$a);
}
?>
</div>
</div>
</body>
</html>