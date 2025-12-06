<?php
require __DIR__ . '/init.php';
require __DIR__ . '/config/db.php'; // добавили подключение к БД

// если пользователь не авторизован — отправляем на страницу логина
if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

// забираем все видео из БД (последние — наверху)
$stmt = $pdo->query("
    SELECT id, title, description, category, video_path, video_url, created_at
    FROM videos
    ORDER BY created_at DESC
");
$videos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" />
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.2.0/css/solid.css">
  <link rel="stylesheet" href="style.css">
  <title>Momentum</title>
</head>
<body>
  <nav class="navbar bg-body-tertiary fixed-top">
  <div class="container-fluid">
    <a href="index.php"><img src="img/momentum_1.png" class="logo"></a>
    <form class="d-flex" role="search">
      <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
      <button class="btn custom-btn" type="submit">
        <i class="bi bi-search"></i>
      </button>
    </form>
    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Momentum</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
          <li class="nav-item">
            <a class="nav-link active" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="team.html">Our Team</a>
          </li>
          <li class="nav-item">
            <!-- пока временная ссылка, ты можешь поменять -->
            <a class="nav-link active" href="admin/add-video.php">Add Video (admin)</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link1 dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Catalog
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="python.html"><img class="img-catalog" src="img/python.svg">Python</a></li>
              <li><a class="dropdown-item" href="#"><img class="img-catalog" src="img/typescript.svg">TypeScript</a></li>
              <li><a class="dropdown-item" href="#"><img class="img-catalog" src="img/ruby.svg">Ruby</a></li>
              <li><a class="dropdown-item" href="#"><img class="img-catalog" src="img/react.svg">React</a></li>
              <li><a class="dropdown-item" href="#"><img class="img-catalog" src="img/js.svg">JavaScript</a></li>
              <li><a class="dropdown-item" href="#"><img class="img-catalog" src="img/golang.svg">Golang</a></li>
              <li><a class="dropdown-item" href="#"><img class="img-catalog" src="img/java.svg">Java</a></li>
              <li><a class="dropdown-item" href="#"><img class="img-catalog" src="img/css.svg">CSS</a></li>
              <li><a class="dropdown-item" href="#"><img class="img-catalog" src="img/php.svg">PHP</a></li>
              <li><a class="dropdown-item" href="#"><img class="img-catalog" src="img/sql.svg">SQL</a></li>
              <li><hr class="dropdown-divider"></li>
            </ul>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="settings.html">Settings</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="courses.php">Все Курсы</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="logout.php">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </div>
  </nav>

<div class="container mt-12 pt-11">
  <div class="row justify-content-center">
    <div class="col-12 col-sm-11 col-md-12 mx-auto">
      <div class="row my-1 py-1">
        <div class="col d-flex flex-wrap justify-content-center overflow-hidden gap-2">
          <button class="border rounded-2 px-2 bg-secondary bg-opacity-25 py-1"><a href="#" class="text-decoration-none text-dark">For You</a></button>
          <button class="border rounded-2 px-2 bg-secondary bg-opacity-25 py-1"><a href="#" class="text-decoration-none text-dark">Front-End</a></button>
          <button class="border rounded-2 px-2 bg-secondary bg-opacity-25 py-1"><a href="#" class="text-decoration-none text-dark">Back-End</a></button>
          <button class="border rounded-2 px-2 bg-secondary bg-opacity-25 py-1"><a href="#" class="text-decoration-none text-dark">Game-Dev</a></button>
          <button class="border rounded-2 px-2 bg-secondary bg-opacity-25 py-1"><a href="#" class="text-decoration-none text-dark">Fullstack</a></button>
          <button class="border rounded-2 px-2 bg-secondary bg-opacity-25 py-1"><a href="#" class="text-decoration-none text-dark">Mobile</a></button>
          <button class="border rounded-2 px-2 bg-secondary bg-opacity-25 py-1"><a href="#" class="text-decoration-none text-dark">Desktop</a></button>
          <button class="border rounded-2 px-2 bg-secondary bg-opacity-25 py-1"><a href="#" class="text-decoration-none text-dark">Machine Learning</a></button>
        </div>
      </div>

      <div class="row my-3">
        <?php if (empty($videos)): ?>
          <p class="text-center text-muted">Пока нет ни одного видео. Зайди в админку и добавь первое 😎</p>
        <?php else: ?>
          <?php foreach ($videos as $video): ?>
            <div class="col-lg-3 col-md-4 col-sm-6 pb-5">
              <!-- ссылка на страницу с видео, которую мы потом сделаем: video.php?id=... -->
              <a href="video.php?id=<?= (int)$video['id'] ?>" class="text-decoration-none text-dark">
                <div class="row px-2">
                  <div class="col ratio ratio-16x9">
                    <!-- пока ставим один и тот же превью-баннер -->
                    <img src="img/java-preview.jpg" alt="<?= htmlspecialchars($video['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                  </div>
                </div>
                <div class="row px-2">
                  <div class="col-2 pt-3">
                    <img class="rounded-circle" width="100%" src="img/momentum_1.png" alt="channel">
                  </div>
                  <div class="col-9 pt-3">
                    <h6 class="p-0 m-0">
                      <?= htmlspecialchars($video['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                    </h6>
                  </div>
                </div>

                <div class="row px-2">
                  <div class="col-2"></div>
                  <div class="col-10 pt-0">
                    <p class="p-0 m-0">Momentum</p>
                    <p class="p-0 m-0">
                      <?= $video['category'] ? htmlspecialchars($video['category'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : 'Без категории' ?>
                      ·
                      <?= $video['created_at'] ? date('d.m.Y', strtotime($video['created_at'])) : '' ?>
                    </p>
                  </div>
                </div>
              </a>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
