 <?php 
//  <!-- подключение шапки -->
 require_once('header.php');
//  вывод названия и айди лошадей для карточки курсы
$resyltHorses = mysqli_query($link, "SELECT * FROM `horses`");
//  вывод имени и айди тренеров для карточки курсы
$resyltTrener = mysqli_query($link, "SELECT * FROM `trener`");
 ?>
<!-- якоря -->
   <div class=" ">
    
    <div id="simple-list-example" class="d-flex flex-column gap-2 simple-list-example-scrollspy text-center">
      <h4 class="mt-4">навигационая панель </h4>
      <a class="p-1 rounded" href="#simple-list-item-1">Создание карточки лошади</a>
      <a class="p-1 rounded" href="#simple-list-item-2">Создание карточки тренер</a>
      <a class="p-1 rounded" href="#simple-list-item-3">Создание карточки курс</a>
 
    </div>
  </div>
    <!-- добавление карточек для лошадей -->
      <div class="d-flex  justify-content-center m-1 mt-5">
        <h1 id="simple-list-item-1">Добавление лошадей</h1>
    </div>
     <section>
         <div class="col">
           
               <form action="progect/addHorded.php" method="post" enctype="multipart/form-data">
                 <div class="card h-100">
                    <div class="m-3">
                        <label for="exampleInputEmail1" class="form-label">Фото</label>
                        <input type="file" name="img" id="">
                    </div>
                    <div class="card-body">
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Кличка</label>
                        <input type="text" class="form-control" id="name" aria-describedby="emailHelp" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label" >описание</label>
                        <input type="text" class="form-control" id="discription" name="discription" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Отправить</button>
                      </div>  </div>
                </form>
            </div>
     </section>

     <!-- добавление карточек для тренеров -->
      <div class="d-flex  justify-content-center m-1 mt-5">
        <h1 id="simple-list-item-2">Добавление Тренеров</h1>
    </div>
     <section>
         <div class="col">
           
               <form action="progect/addTrener.php" method="post" enctype="multipart/form-data">
                 <div class="card h-100 m-1">
                    <div class="m-3">
                        <label for="exampleInputEmail1" class="form-label">Фото</label>
                        <input type="file" name="img" id="">
                    </div>
                    <div class="card-body">
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Фио</label>
                        <input type="text" class="form-control" id="name" aria-describedby="emailHelp" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label" >описание</label>
                        <input type="text" class="form-control" id="discription" name="discription" required>
                    </div>
                    <div class="mb-3">
                        <label for="old" class="form-label" >возраст</label>
                        <input type="text" class="form-control" id="old" name="old" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Отправить</button>
                   </div>  </div>
                </form>
             
            </div>  
     </section>
      <!-- добавление карточек для тренеров -->
      <div class="d-flex  justify-content-center m-1 mt-5">
        <h1 id="simple-list-item-3">Добавление курсов</h1>
    </div>
     <section>
         <div class="col">
           
               <form action="progect/addCuers.php" method="post" enctype="multipart/form-data">
                 <div class="card h-100 m-1">
                    <div class="card-body">
                       <div class="m-3">
                        <label for="exampleInputEmail1" class="form-label">Фото</label>
                        <input type="file" name="img" id="">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Название</label>
                        <input type="text" class="form-control" id="name" aria-describedby="emailHelp" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label" >описание</label>
                        <input type="text" class="form-control" id="discription" name="discription" required>
                    </div>
                      <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label" > цена</label>
                        <input type="text" class="form-control" id="" name="price" required>
                    </div>
                    <!-- выпадающие списки лошади-->
                    <div class="mb-3">
                    <label for="horses1" class="form-label" >Выбор лошади</label>
                      <select class="form-select" aria-label="Пример выбора по умолчанию" name="idHorses">
                        <option selected >Откройте это меню выбора Лошади</option>
                        <?php while($outputHorses = mysqli_fetch_assoc($resyltHorses)){ ?>
                        <option value="<?php echo $outputHorses['id']; ?>"><?php echo $outputHorses['name']; ?></option>
                      <?php } ?>
                      </select>
                    </div>
                      <!-- выпадающие тренер -->
                    <div class="mb-3">
                   <label for="trener" class="form-label" >Выбор тренера</label>
                      <select class="form-select" aria-label="Пример выбора по умолчанию" name="IdTrener">
                        <option selected >Откройте это меню выбора тренера</option>
                        <?php while($outputTrener = mysqli_fetch_assoc($resyltTrener)){ ?>
                        <option value="<?php echo $outputTrener['id']; ?>"><?php echo $outputTrener['name']; ?></option>
                      <?php } ?>
                      </select>
                      <!-- количество занятий -->
                         <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label" > количество занятий</label>
                        <input type="text" class="form-control" id="" name="number" required>
                    </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Отправить</button>
                   </div>  </div>
                </form>
             
            </div>  
     </section>
<footer>
  <nav class="navbar bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">
      <img src="/docs/5.3/assets/brand/bootstrap-logo.svg" alt="Logo" width="30" height="24" class="d-inline-block align-text-top">
      Ковбойская лавка
    </a>
    <p>обратная связь: lox@gmail.com</p>
  </div>
</nav>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/bootstrap.js"></script>
</footer>
</body>
</html>