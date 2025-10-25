 <?php 
//  <!-- подключение шапки -->
 require_once('header.php');

 ?>
 <!-- форма регистрации -->

<div class="d-flex  justify-content-center m-1 mt-5">
    <h1>Авторизация</h1>
 </div>
<form action="progect/pr_avtorization.php" method="post" class="d-flex  justify-content-center">
 <section class="mx-5">

 <div class="mx-5 my-2">
  <label for="">Введите свой логин</label>
  <input type="text" class="form-control" placeholder="Имя пользователя" aria-label="Логин" aria-describedby="basic-addon1" name="login">
</div>

 <div class="mx-5 my-2">
  <label for="">Введите свой пароль </label>
  <input type="password" class="form-control" placeholder="Имя пользователя" aria-label="Пароль" aria-describedby="basic-addon1" name="password">
</div>
 <div class="mx-5 my-2">
 <p><a href="registration.php" class="link-success">Если вы еще на зарегистрированы, можете зарегистрироваться тут</a></p>
 <button type="submit" class="btn btn-primary">Отправить</button>
</div>

 
</section>
</form>