<?php
require_once('connect.php');

// получаем post запросы
$name=$_POST['name'];
$discription=$_POST['discription'];
$price=$_POST['price'];
$IdHorses=$_POST['idHorses'];
$IdTrener=$_POST['IdTrener'];
$number=$_POST['number'];
// траблы с картинкой
// путь для сохранения
$pyti = 'img/';
// название
 $img = basename($_FILES['img']['name']);
// полный путь
// для сохранения
$polnipyti1 ='../' . $pyti . $img;
if (move_uploaded_file($_FILES['img']['tmp_name'], $polnipyti1)) {

$srt="INSERT INTO `courses1`(`img`, `name`, `discription`, `price`, `id_horses`, `id_trener`,`number`) 
    VALUES ('$img', '$name','$discription','$price','$IdHorses','$IdTrener','$number')";

if($link->query($srt)){
    echo '<script>alert("Успешно")</script>';
    echo '<script>window.location.href = "../addCartAdmin.php";</script>'; 
}else{
    echo('Данные не были введены или произошла ошибка');
   echo '<script>window.location.href = "../addCartAdmin.php";</script>'; 
}
}else{
    echo('Картинка не сохранилась');
       echo '<script>window.location.href = "../addCartAdmin.php";</script>'; 
}


 

?>
