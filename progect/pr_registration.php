<?php 
// подключение к бд
require_once('connect.php');
// проверка успешности передачи через post
if(isset($_POST['name']) && isset($_POST['login'])  && isset($_POST['email'])   && isset($_POST['number'])   && isset($_POST['password']) ){
    // ловим даные 
    $name = mysqli_real_escape_string($link, $_POST['name']);
    $login =  mysqli_real_escape_string($link, $_POST['login']);
    $email =  mysqli_real_escape_string($link, $_POST['email']);
    $number =  mysqli_real_escape_string($link, $_POST['number']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
// добавление их в бд
    $resylt = mysqli_query($link,"INSERT INTO `user`(`name`, `login`, `email`, `phone`, `password`, `statys`) 
    VALUES ('$name','$login','$email','$number','$password','user')");

// проверка на успешность
    if($resylt){
        echo '<script>alert("успешно")</script>' ;
        echo '<script> window.location.href = " ../avtorization.php " </script>';
    }else{
        echo '<script>alert("Произошла ошибка")</script>' ;
        echo '<script> window.location.href = " ../registration.php " </script>';
    }

}else{
    echo '<script>alert("Что-то с вводом данных пошла не так")</script>' ;
    echo '<script> window.location.href = " ../registration.php " </script>';
}
?>
