<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Danh lam thắng cảnh</title>

<style>
body {
    font-family: Arial;
}

.box {
    width: 700px;
    margin: 20px auto;
    border: 1px solid #ccc;
}

.title {
    background: #2ca6a4;
    color: white;
    text-align: center;
    padding: 10px;
    font-weight: bold;
}

.content {
    background: #cfe8e8;
    padding: 20px;
}

a {
    text-decoration: none;
    color: blue;
}

img {
    width: 400px;
    height: 250px;
    object-fit: cover;
    margin-top: 10px;
    border-radius: 5px;
}
</style>

</head>
<body>

<div class="box">
<div class="title" id="top">DANH LAM THẮNG CẢNH</div>

<div class="content">

<?php
// 🔥 MẢNG 2 CHIỀU
$mang_dia_danh = array(
    array("ma"=>"nt","ten"=>"Thành phố Đà Nẵng","hinh"=>"danang.jpg"),
    array("ma"=>"dl","ten"=>"Thành phố Sa Pa","hinh"=>"sapa.jpg"),
    array("ma"=>"hl","ten"=>"Vịnh Hạ Long","hinh"=>"halong.jpg"),

);

// 👉 HIỂN THỊ DANH SÁCH LINK
echo "<b>Danh sách địa danh:</b><br>";

foreach($mang_dia_danh as $mot_dia_danh){
    $ten = $mot_dia_danh['ten'];
    $mdd = $mot_dia_danh['ma'];

    echo "<a href='#$mdd'><b>$ten</b></a><br>";
}

echo "<hr>";

// 👉 HIỂN THỊ CHI TIẾT
foreach($mang_dia_danh as $mot_dia_danh){

    $mdd = $mot_dia_danh['ma'];
    $ten = $mot_dia_danh['ten'];
    $hinh = $mot_dia_danh['hinh'];

    echo "<p align='center'>
            <a name='$mdd'></a>
            <b>$ten</b><br>
            <img src='thang_canh/$hinh'><br>
            <a href='#top'>⬆ Quay về đầu trang</a>
          </p>";
}
?>

</div>
</div>

</body>
</html>