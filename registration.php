 <?php 
//  <!-- подключение шапки -->
 require_once('header.php');

 ?>
 <!-- форма регистрации -->

<div class="d-flex  justify-content-center m-1 mt-5">
    <h1>Регистрация</h1>
 </div>
<form action="progect/pr_registration.php" method="post" class="d-flex  justify-content-center">
 <section class="mx-5">
 <div class="mx-5 my-2">
  <label for="">Напишите свое полное ФИО</label>
  <input type="text" class="form-control" placeholder="Имя пользователя" aria-label="Имя пользователя" aria-describedby="basic-addon1" name="name">
</div>

 <div class="mx-5 my-2">
  <label for="">Придумайте логин</label>
  <input type="text" class="form-control" placeholder="Имя пользователя" aria-label="Логин" aria-describedby="basic-addon1" name="login">
</div>

 <div class="mx-5 my-2">
  <label for="">Напишите свою почту </label>
  <input type="email" class="form-control" placeholder="Имя пользователя" aria-label="Почта" aria-describedby="basic-addon1" name="email">
</div>


 <div class="mx-5 my-2">
  <label for="">Напишите свой номер телефона по которому можно будет обратиться </label>
  <input type="text" class="form-control" placeholder="Имя пользователя" aria-label="Номер телефона" aria-describedby="basic-addon1" name="number">
</div>

 <div class="mx-5 my-2">
  <label for="">Придумайте пароль </label>
  <input type="password" class="form-control" placeholder="Имя пользователя" aria-label="Пароль" aria-describedby="basic-addon1" name="password">
</div>
 <div class="mx-5 my-2">
 <p><a href="avtorization.php" class="link-success">Если вы уже зарегистрированы, можете авторизироваться тут</a></p>
 <button type="submit" class="btn btn-primary">Отправить</button>
</div>

 
</section>
</form>