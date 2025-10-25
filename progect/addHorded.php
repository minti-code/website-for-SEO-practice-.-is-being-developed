<?php
require_once('connect.php');

// получаем get запросы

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

$request = mysqli_query($link, "INSERT INTO `horses` (`name`, `discription`, `img`) VALUES ('$name', '$discription', '$img')");
if(isset($request)){
    echo '<script>alert("Успешно")</script>';
    echo '<script>window.location.href = "../addCartAdmin.php";</script>'; 
}else{
    echo('Данные не были введены или произошла ошибка');
   echo '<script>window.location.href = "../addCartAdmin.php";</script>'; 
}}
else{
    echo('Картинка не сохранилась');
       echo '<script>window.location.href = "../addCartAdmin.php";</script>'; 
}


 

?>
