<?php
require_once('connect.php');

// получаем get запросы
$img=$_POST['img'];
$old=$_POST['old'];
$name=$_POST['name'];
$discription=$_POST['discription'];
// траблы с картинкой
// путь для сохранения
$pyti = 'img/';
// название
    $img = basename($_FILES['img']['name']);
// полный путь
// для сохранения
$polnipyti1 ='../' . $pyti . $img;
if (move_uploaded_file($_FILES['img']['tmp_name'], $polnipyti1)) {

$request = mysqli_query($link, "INSERT INTO `trener`( `name`, `old`, `discription`, `img`) VALUES ('$name','$old','$discription','$img')");
if(isset($request)){
    echo '<script>alert("Успешно")</script>';
    echo '<script>window.location.href = "../addCartAdmin.html";</script>'; 
}else{
    echo('Данные не были введены или произошла ошибка');
   echo '<script>window.location.href = "../addCartAdmin.html";</script>'; 
}}
else{
    echo('Картинка не сохранилась');
       echo '<script>window.location.href = "../addCartAdmin.html";</script>'; 
}


 

?>
