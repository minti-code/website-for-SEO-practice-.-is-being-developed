<section class="black">
 <?php 
//  <!-- подключение шапки -->
 require_once('header.php');
// вывод 3 курсов
$resyltCourses1 = mysqli_query($link, "SELECT * FROM `courses1` ");

 ?>


    <!-- все курсы -->

 <!-- курсы -->
<div class="d-flex  justify-content-center m-1 mt-5">
    <h1 class="text-white">Популярные уроки верховой езды</h1>
 </div>
  <div class="row row-cols-1 row-cols-md-3 g-4">
          <!-- выврд данных из бд -->
     <?php while($outpytCuers = mysqli_fetch_assoc($resyltCourses1)){ ?>
    <div class="col">
      <div class="card" >
        <div class="row g-0">
              <div class="col-md-4">
                <img src="img/<?php echo $outpytCuers['img']; ?> " class="img-fluid rounded-start" alt="...">
              </div>
              <div class="col-md-8">
                <div class="card-body">
                  <h5 class="card-title"><?php echo $outpytCuers['name']; ?>и</h5>
                  <p class="card-text"><?php echo $outpytCuers['discription']; ?></p>
                  <p class="card-text"> Цена: <?php echo $outpytCuers['price']; ?> р  Количество занятий: <?php echo $outpytCuers['number']; ?> </p>
                  <a href="#" class="btn btn-primary">Записаться</a>
                </div>
              </div>
            </div>
            
      </div> </div><?php } ?>
    </div>

    </section>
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