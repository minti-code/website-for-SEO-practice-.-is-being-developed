<?php
$link = mysqli_connect("localhost", "root", "", "horses");

if (!$link) {
    die('ошибка подключения: ' . mysqli_connect_error());
}
?>