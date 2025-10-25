
 <?php 
//  <!-- подключение шапки -->
 require_once('header.php');

//  вывод из базы тренеров
$resylt = mysqli_query($link, "SELECT * FROM `trener` LIMIT 3");
// вывод 3 курсов
$resyltCourses1 = mysqli_query($link, "SELECT * FROM `courses1` LIMIT 3");
 ?>
<!-- представление -->
<section class="imgBack d-flex flex-column align-items-start p-5 w-60 mx-auto">
    <h1 class="display-1 text-white">Открой для себя мир конного спорта!</h1>
    <h2 class="display-4 text-white">Обучаем с основ до профессионального уровня, даже если Вы до этого никогда не были в седле. Уроки проходят в группах или индивидуально, а лошадки подбираются в соответствии с возрастом, весом и навыками всадника.</h2>
    <a href="lkApl.php" class="btn btn-light">Записаться</a>
</section>

<!-- слайдер -->
<div class="d-flex  justify-content-center m-1 mt-5">
    <h1>Лучшие лошади в нашей конюшне</h1>
 </div>
 <section class="my-2 mx-5 ">
    <div id="carouselExampleAutoplaying" class="carousel slide m-100" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active rounded-1">
        <img src="img/horses1.jpg" class="myStyleImg rounded-3" alt="...">
        </div>
        <div class="carousel-item rounded-1">
        <img src="img/horses2.jpg" class="myStyleImg rounded-3" alt="...">
        </div>
        <div class="carousel-item rounded-1">
        <img src="img/horses3.jpg" class="myStyleImg rounded-3" alt="...">
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Предыдущий</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Следующий</span>
    </button>
    </div>
</section>
<!-- информационый блок -->
 <div class="d-flex  justify-content-center m-1 mt-5">
    <h1>Наши лучшие тренера конного спорта</h1>
 </div>
 
  <section class="d-flex justify-content-evenly">
    <!-- добавление в карточки вывод из базы данных -->
     <?php
     while($output=mysqli_fetch_assoc($resylt)){
     ?>
    <div class="card" style="width: 18rem;">
        <img src="img/<?php echo $output['img']; ?>" class="card-img-top" alt="...">
        <div class="card-body">
          <p class="card-text"><?php echo $output['name']; ?>.</p>
          <p class="card-text"><?php echo $output['discription']; ?>.</p>
        </div>
      </div>
      <?php } ?>
  </section>
  <!-- скидки -->
<section class="my-5">
    <div class="card text-center">
    <div class="card-body">
      <h5 class="card-title"> Скидка на первое занятие 50%</h5>
      <p class="card-text">Если вы впервые у нас то можете попробовать 1 пробный курс на месяц со скидкой 50%</p>
      <a href="lkApl.php" class="btn btn-dark">Записаться</a>
    </div>
 
  </div></section>

  <!-- курсы -->
<div class="d-flex  justify-content-center m-1 mt-5">
    <h1>Популярные уроки верховой езды</h1>
 </div>
  <div class="row row-cols-1 row-cols-md-3 g-4">
       <?php
     while($outputCourses1=mysqli_fetch_assoc($resyltCourses1)){
     ?>
    <div class="col">
 
      <div class="card">
        <div class="row g-0">
              <div class="col-md-4">
                <img src="img/<?php echo $outputCourses1['img']; ?>" class="img-fluid rounded-start" alt="...">
              </div>
              <div class="col-md-8">
                <div class="card-body">
                  <h5 class="card-title"><?php echo $outputCourses1['name']; ?></h5>
                  <p class="card-text"><?php echo $outputCourses1['discription']; ?>.</p>
                  <form action="cardInfa.php" method="get">
                  <input type="hidden" name="<?php echo $outputCourses1['id']; ?>">
                 <a href="cardInfa.php"> <button type="button"  class="btn btn-dark"> Подробнее</button></a>
                 
                  </form>
                </div>
              </div>
            </div>
      </div>
      
    </div>
    <?php } ?>
  </div>
    <div class="d-flex  justify-content-center m-2">
        <a class="h4">Смотреть еще...</a>
     </div>

     <!-- Что нужно приобрести -->
     <div class="d-flex  justify-content-center m-1 mt-5">
        <h1>Какой спортивный инвентарь потребуется</h1>
 
     </div>
    <div class="d-flex  justify-content-center" >
        <p class="h4 m-2 "><b>Для всадника:</b><br>
            Шлем — обязательный элемент защиты головы <br>
            Перчатки — обеспечивают лучшее сцепление рук с поводьями.<br>
            Джодпуры (бриджи) — специальные брюки с кожаными вставками на коленях и бедрах для предотвращения скольжения в седле.<br>
            Чулки или сапоги — высокие ботинки защищают ноги от ударов и позволяют удобно держать стремена.<br>
            Куртка для верховой езды — легкая куртка, облегающая фигуру, часто используется зимой или в прохладную погоду.<br>
            Хлыст — вспомогательное средство управления лошадью, используемое осторожно и аккуратно.<br>
            Запасные шпоры — металлические наконечники на каблуках обуви, применяемые для передачи команд лошади ногой.<br>
            Подушка или протектор спины — дополнительный аксессуар для защиты поясницы и позвоночника.<br><br>
            <b>Для лошади инвентарь подготавливаем мы:<br></b>
            Седло — основное приспособление для удобства всадника и контроля над лошадью.<br>
            Стремена — используются для поддержки всадника ногами.<br>
            Попона — покрывало, защищающее спину животного от потертостей и загрязнений.<br>
            Повода — веревки, используемые для направления движения лошади.<br>
            Оголовье (шлея) — конструкция, состоящая из ремней и пряжек, крепящихся на голове лошади для закрепления поводов.<br>
            Конская сбруя — общий термин для обозначения всех аксессуаров, необходимых для правильного крепления седла и оголовья.<br>
            Щетки и щипцы для ухода за шерстью — инструменты для чистки шерсти и кожи лошади перед занятиями.<br>
            Кормушки и ведра — аксессуары для кормления и поения лошадей.</p>
    </div>
     
    <!-- отзывы -->
  <div class="d-flex  justify-content-center m-1 mt-5">
    <h1>Отзывы</h1>
 </div>
  <div class="row row-cols-1 row-cols-md-3 g-4">
    <div class="col">
      <div class="card">
        <div class="row g-0">
              <div class="col-md-4">
                <img src="..." class="img-fluid rounded-start" alt="...">
              </div>
              <div class="col-md-8">
                <div class="card-body">
                  <h5 class="card-title">Заголовок карточки</h5>
                  <p class="card-text">Это более широкая карточка с вспомогательным текстом ниже в качестве естественного перехода к дополнительному контенту. Этот контент немного длиннее.</p>
                   <p class="card-text"><small class="text-body-secondary">Последнее обновление 3 мин. назад</small></p>
                </div>
              </div>
            </div>
      </div>
    </div>
    <div class="col">
        <div class="card">
          <div class="row g-0">
                <div class="col-md-4">
                  <img src="..." class="img-fluid rounded-start" alt="...">
                </div>
                <div class="col-md-8">
                  <div class="card-body">
                    <h5 class="card-title">Заголовок карточки</h5>
                    <p class="card-text">Это более широкая карточка с вспомогательным текстом ниже в качестве естественного перехода к дополнительному контенту. Этот контент немного длиннее.</p>
                    <p class="card-text"><small class="text-body-secondary">Последнее обновление 3 мин. назад</small></p>
                  </div>
                </div>
              </div>
        </div>
      </div>
      <div class="col">
        <div class="card">
          <div class="row g-0">
                <div class="col-md-4">
                  <img src="..." class="img-fluid rounded-start" alt="...">
                </div>
                <div class="col-md-8">
                  <div class="card-body">
                    <h5 class="card-title">Заголовок карточки</h5>
                    <p class="card-text">Это более широкая карточка с вспомогательным текстом ниже в качестве естественного перехода к дополнительному контенту. Этот контент немного длиннее.</p>
                     <p class="card-text"><small class="text-body-secondary">Последнее обновление 3 мин. назад</small></p>
                  </div>
                </div>
              </div>
        </div>
      </div>
    </div>
    <div class="d-flex  justify-content-center m-2">
        <a class="h4">Смотреть еще...</a>
     </div>

<!-- подвал -->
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