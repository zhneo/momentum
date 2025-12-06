<?php
require __DIR__ . '/init.php';
require __DIR__ . '/config/db.php';

// если пользователь не авторизован — отправляем на логин
if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

// забираем id видео из GET
$video_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$video_id) {
    http_response_code(400);
    echo "Некорректный ID видео.";
    exit;
}

// загружаем видео из БД
$stmt = $pdo->prepare("
    SELECT id, title, description, category, video_path, video_url, created_at
    FROM videos
    WHERE id = :id
");
$stmt->execute([':id' => $video_id]);
$video = $stmt->fetch();

if (!$video) {
    http_response_code(404);
    echo "Видео не найдено.";
    exit;
}

// обработка отправки комментария
$comment_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = trim($_POST['comment'] ?? '');

    if ($content === '') {
        $comment_error = 'Комментарий не может быть пустым.';
    } else {
        // предполагаю, что в сессии есть $_SESSION['user_id']
        // если у тебя другое поле — замени здесь
        $user_id = $_SESSION['user_id'] ?? null;

        $stmt = $pdo->prepare("
            INSERT INTO comments (video_id, user_id, content)
            VALUES (:video_id, :user_id, :content)
        ");
        $stmt->execute([
            ':video_id' => $video_id,
            ':user_id'  => $user_id,
            ':content'  => $content,
        ]);

        // чтобы не повторно не отправился POST при обновлении страницы
        header("Location: video.php?id=" . $video_id . "#comments");
        exit;
    }
}

// загружаем комментарии для этого видео
$stmt = $pdo->prepare("
    SELECT c.id, c.content, c.created_at,
           u.username
    FROM comments c
    LEFT JOIN users u ON c.user_id = u.id
    WHERE c.video_id = :video_id
    ORDER BY c.created_at DESC
");
$stmt->execute([':video_id' => $video_id]);
$comments = $stmt->fetchAll();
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
  <title>Momentum – <?= htmlspecialchars($video['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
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

<div class="container" style="padding-top: 90px;">
  <div class="row g-4">

    <!-- ОСНОВНОЕ ВИДЕО -->
    <main class="col-12 col-lg-8">
      <div class="video mx-5 mx-md-4 mx-sm-1 mx-2" style="max-width:1100px;">
        <div class="ratio ratio-16x9 mt-2">
          <?php if (!empty($video['video_path'])): ?>
            <!-- Локальный файл -->
            <video controls>
              <source src="<?= htmlspecialchars($video['video_path'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
              Ваш браузер не поддерживает видео-тег.
            </video>
          <?php elseif (!empty($video['video_url']) && (str_contains($video['video_url'], 'youtube.com') || str_contains($video['video_url'], 'youtu.be'))): ?>
            <!-- YouTube-ссылка, встраиваем через iframe -->
            <?php
              // простая конвертация youtube url -> embed
              $url = $video['video_url'];
              if (str_contains($url, 'watch?v=')) {
                  $video_code = explode('watch?v=', $url)[1];
                  $video_code = explode('&', $video_code)[0];
                  $embed_url  = 'https://www.youtube.com/embed/' . $video_code;
              } elseif (str_contains($url, 'youtu.be/')) {
                  $video_code = explode('youtu.be/', $url)[1];
                  $video_code = explode('?', $video_code)[0];
                  $embed_url  = 'https://www.youtube.com/embed/' . $video_code;
              } else {
                  $embed_url = $url;
              }
            ?>
            <iframe src="<?= htmlspecialchars($embed_url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                    title="YouTube video player"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen></iframe>
          <?php elseif (!empty($video['video_url'])): ?>
            <!-- Просто внешняя ссылка -->
            <div class="d-flex align-items-center justify-content-center bg-dark text-white">
              <p class="p-3">Видео доступно по ссылке:
                <a href="<?= htmlspecialchars($video['video_url'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" target="_blank" class="link-light">
                  открыть
                </a>
              </p>
            </div>
          <?php else: ?>
            <div class="d-flex align-items-center justify-content-center bg-secondary text-white">
              <p class="p-3">Видео файл не найден.</p>
            </div>
          <?php endif; ?>
        </div>

        <!-- Теги (можно подставить категорию) -->
        <div class="d-flex flex-wrap gap-2 mb-2 pt-2">
          <?php if (!empty($video['category'])): ?>
            <span class="badge text-bg-secondary fs-6 px-3 py-2 text-decoration-none">
              #<?= htmlspecialchars($video['category'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
            </span>
          <?php endif; ?>
        </div>

        <!-- Заголовок -->
        <h3 class="mt-3">
            <?= htmlspecialchars($video['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
        </h3>

        <div class="d-flex align-items-center justify-content-between flex-wrap text-body-secondary small mt-2 pt-2">
          <p class="mb-2 mb-sm-0">
            <!-- тут можно потом сделать просмотры, пока только дата -->
            <?= $video['created_at'] ? date('d.m.Y H:i', strtotime($video['created_at'])) : '' ?>
          </p>
        </div>

        <hr class="my-3">

        <!-- Блок канала + описание -->
        <div class="d-flex align-items-start mt-3 pb-4">
          <img src="img/momentum_1.png" width="40" height="40" class="rounded-circle me-3" alt="Momentum">
          <div class="flex-grow-1 lh-sm">
            <p class="mb-1 fw-semibold">Momentum</p>
            <span class="small text-body-secondary">Лучшее IT-комьюнити</span>

            <?php if (!empty($video['description'])): ?>
              <p class="mt-3 mb-0">
                <?= nl2br(htmlspecialchars($video['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) ?>
              </p>
            <?php endif; ?>
          </div>
        </div>

        <!-- КОММЕНТАРИИ -->
        <section id="comments" class="mt-4 mb-5">
          <h5 class="mb-3">Комментарии (<?= count($comments) ?>)</h5>

          <?php if ($comment_error): ?>
            <div class="alert alert-danger py-2 small"><?= htmlspecialchars($comment_error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></div>
          <?php endif; ?>

          <!-- Форма добавления комментария -->
          <form method="post" class="mb-4">
            <div class="mb-2">
              <label for="comment" class="form-label small">Оставьте комментарий</label>
              <textarea name="comment" id="comment" rows="3" class="form-control" placeholder="Напишите что-нибудь полезное..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Отправить</button>
          </form>

          <!-- Список комментариев -->
          <?php if (empty($comments)): ?>
            <p class="text-muted small">Пока нет ни одного комментария. Будь первым ✨</p>
          <?php else: ?>
            <div class="vstack gap-3">
              <?php foreach ($comments as $c): ?>
                <div class="border rounded-3 p-2">
                  <div class="d-flex align-items-center mb-1">
                    <strong class="me-2">
                      <?= htmlspecialchars($c['username'] ?? 'Аноним', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                    </strong>
                    <span class="text-muted small">
                      <?= $c['created_at'] ? date('d.m.Y H:i', strtotime($c['created_at'])) : '' ?>
                    </span>
                  </div>
                  <div class="small">
                    <?= nl2br(htmlspecialchars($c['content'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </section>

      </div>
    </main>

    <!-- ПРАВАЯ КОЛОНКА (рекомендованные видео — пока статичны / как у тебя было) -->
    <aside class="col-12 col-lg-4 ps-lg-3">
      <div class="vstack gap-2">
        <!-- можешь потом здесь вывести другие видео из БД -->
        <a href="#" class="list-group-item list-group-item-action rounded-3 p-2 text-decoration-none">
          <div class="row g-2 align-items-start">
            <div class="col-5">
              <div class="ratio ratio-16x9">
                <img src="img/java-preview.jpg" class="img-fluid rounded object-fit-cover" alt="preview">
              </div>
            </div>
            <div class="col-7">
              <div class="fw-semibold">Другие уроки</div>
              <div class="small text-body-secondary">Momentum</div>
            </div>
          </div>
        </a>
      </div>
    </aside>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
