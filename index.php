<?php
require __DIR__ . '/init.php';
require __DIR__ . '/config/db.php';

// если пользователь не авторизован — отправляем на страницу логина
if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

// начальная загрузка (For You) — просто все видео
$stmt = $pdo->query("
    SELECT id, title, description, category, video_path, video_url, preview_path, created_at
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

  <style>
    /* маленький стиль для активной категории */
    .category-btn.active-category {
        background-color: #0d6efd !important;
        color: #fff !important;
    }
    .category-btn {
        border-radius: .5rem;
        border: 1px solid rgba(108,117,125,.5);
        background-color: rgba(108,117,125,.25);
        padding: .25rem .75rem;
        font-size: 0.9rem;
    }
  </style>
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

      <!-- КНОПКИ КАТЕГОРИЙ -->
      <div class="row my-1 py-1">
        <div class="col d-flex flex-wrap justify-content-center overflow-hidden gap-2">
          <button type="button"
                  class="category-btn active-category"
                  data-category="all">
            All
          </button>
          <button type="button" class="category-btn" data-category="Front-End">Front-End</button>
          <button type="button" class="category-btn" data-category="Back-End">Back-End</button>
          <button type="button" class="category-btn" data-category="Game-Dev">Game-Dev</button>
          <button type="button" class="category-btn" data-category="Fullstack">Fullstack</button>
          <button type="button" class="category-btn" data-category="Mobile">Mobile</button>
          <button type="button" class="category-btn" data-category="Desktop">Desktop</button>
          <button type="button" class="category-btn" data-category="Machine Learning">Machine Learning</button>
        </div>
      </div>

      <!-- КОНТЕЙНЕР С ВИДЕО-КАРТОЧКАМИ -->
      <div class="row my-3" id="videosContainer">
        <?php if (empty($videos)): ?>
          <p class="text-center text-muted">Пока нет ни одного видео. Зайди в админку и добавь первое 😎</p>
        <?php else: ?>
          <?php foreach ($videos as $video): ?>
            <div class="col-lg-3 col-md-4 col-sm-6 pb-5">
              <a href="video.php?id=<?= (int)$video['id'] ?>" class="text-decoration-none text-dark">
                <div class="row px-2">
                  <div class="col ratio ratio-16x9">
                    <?php
                      $thumb = !empty($video['preview_path'])
                        ? htmlspecialchars($video['preview_path'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
                        : 'img/java-preview.jpg';
                    ?>
                    <img src="<?= $thumb ?>" alt="<?= htmlspecialchars($video['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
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

<!-- AJAX-скрипт для фильтрации по категориям -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const videosContainer = document.getElementById('videosContainer');
    const categoryButtons = document.querySelectorAll('.category-btn');

    function escapeHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function setActiveButton(btn) {
        categoryButtons.forEach(b => b.classList.remove('active-category'));
        if (btn) btn.classList.add('active-category');
    }

    async function loadVideosByCategory(category, clickedBtn) {
        setActiveButton(clickedBtn);

        let url = 'admin/videos_api.php?action=list';
        if (category && category !== 'all') {
            url += '&category=' + encodeURIComponent(category);
        }

        videosContainer.innerHTML = '<p class="text-center text-muted py-5">Загружаем видео...</p>';

        try {
            const resp = await fetch(url);
            const data = await resp.json();

            if (!data.success) {
                videosContainer.innerHTML =
                    '<p class="text-center text-danger py-5">Ошибка: ' + escapeHtml(data.error || 'Не удалось загрузить видео') + '</p>';
                return;
            }

            const videos = data.videos || [];

            if (videos.length === 0) {
                videosContainer.innerHTML =
                    '<p class="text-center text-muted py-5">Видео в этой категории пока нет.</p>';
                return;
            }

            let html = '';
            videos.forEach(v => {
                const thumb = v.preview_path && v.preview_path !== ''
                    ? escapeHtml(v.preview_path)
                    : 'img/java-preview.jpg';

                const title = escapeHtml(v.title);
                const categoryLabel = escapeHtml(v.category_label || 'Без категории');
                const dateLabel = v.created_at ? escapeHtml(v.created_at.substring(0, 10)) : '';

                html += `
<div class="col-lg-3 col-md-4 col-sm-6 pb-5">
  <a href="video.php?id=${v.id}" class="text-decoration-none text-dark">
    <div class="row px-2">
      <div class="col ratio ratio-16x9">
        <img src="${thumb}" alt="${title}">
      </div>
    </div>
    <div class="row px-2">
      <div class="col-2 pt-3">
        <img class="rounded-circle" width="100%" src="img/momentum_1.png" alt="channel">
      </div>
      <div class="col-9 pt-3">
        <h6 class="p-0 m-0">${title}</h6>
      </div>
    </div>
    <div class="row px-2">
      <div class="col-2"></div>
      <div class="col-10 pt-0">
        <p class="p-0 m-0">Momentum</p>
        <p class="p-0 m-0">${categoryLabel} · ${dateLabel}</p>
      </div>
    </div>
  </a>
</div>`;
            });

            videosContainer.innerHTML = html;

        } catch (e) {
            console.error(e);
            videosContainer.innerHTML =
                '<p class="text-center text-danger py-5">Ошибка загрузки данных. Проверь сервер и консоль.</p>';
        }
    }

    // навешиваем обработчики на кнопки
    categoryButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const cat = this.dataset.category || 'all';
            loadVideosByCategory(cat, this);
        });
    });

    // при желании можно сразу грузить "all" через AJAX:
    // loadVideosByCategory('all', document.querySelector('.category-btn[data-category="all"]'));
});
</script>
</body>
</html>
