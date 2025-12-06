<?php

if (file_exists(__DIR__ . '/init.php')) {
    require __DIR__ . '/init.php';
}

// Подключение к БД
require __DIR__ . '/config/db.php';

// Вспомогательная функция для JSON-ответов
function json_response($data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// =================== API-режим ===================
if (isset($_GET['action'])) {
    $action = $_GET['action'];

    // Безопасность: только AJAX

    // ---------- LIST / FILTER / SORT ----------
    if ($action === 'list') {
        $search   = trim($_GET['search'] ?? '');
        $sort     = $_GET['sort'] ?? 'none';

        // фильтры из сайдбара
        $type     = $_GET['type'] ?? '';         
        $level    = $_GET['level'] ?? '';        
        $has_job  = $_GET['has_job'] ?? '';      
        $d_from   = $_GET['duration_from'] ?? '';
        $d_to     = $_GET['duration_to'] ?? '';
        $prof_f   = trim($_GET['profession'] ?? '');

        $sql = "SELECT id, title, type, level, has_job, duration_months, profession, price, rating
                FROM courses";
        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = "(LOWER(title) LIKE :search OR LOWER(profession) LIKE :search)";
            $params[':search'] = '%' . mb_strtolower($search, 'UTF-8') . '%';
        }

        if ($type === 'Курс' || $type === 'Профессия') {
            $where[] = "type = :type";
            $params[':type'] = $type;
        }

        if ($level === 'Для новичков' || $level === 'Для продвинутых') {
            $where[] = "level = :level";
            $params[':level'] = $level;
        }

        if ($has_job === 'yes') {
            $where[] = "has_job = TRUE";
        } elseif ($has_job === 'no') {
            $where[] = "has_job = FALSE";
        }

        if ($d_from !== '' && is_numeric($d_from)) {
            $where[] = "duration_months >= :dfrom";
            $params[':dfrom'] = (int)$d_from;
        }

        if ($d_to !== '' && is_numeric($d_to)) {
            $where[] = "duration_months <= :dto";
            $params[':dto'] = (int)$d_to;
        }

        if ($prof_f !== '') {
            $where[] = "LOWER(profession) LIKE :prof";
            $params[':prof'] = '%' . mb_strtolower($prof_f, 'UTF-8') . '%';
        }

        if ($where) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        // Сортировка
        switch ($sort) {
            case 'priceAsc':
                $sql .= " ORDER BY price ASC";
                break;
            case 'priceDesc':
                $sql .= " ORDER BY price DESC";
                break;
            case 'durationAsc':
                $sql .= " ORDER BY duration_months ASC";
                break;
            case 'durationDesc':
                $sql .= " ORDER BY duration_months DESC";
                break;
            case 'ratingDesc':
                $sql .= " ORDER BY rating DESC";
                break;
            default:
                $sql .= " ORDER BY id ASC";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        json_response(['success' => true, 'courses' => $rows]);
    }

    // ---------- ADD (INSERT) ----------
    if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $title      = trim($_POST['title'] ?? '');
        $type       = trim($_POST['type'] ?? '');
        $level      = trim($_POST['level'] ?? '');
        $has_job    = ($_POST['has_job'] ?? '') === 'yes';
        $duration   = (int)($_POST['duration'] ?? 0);
        $profession = trim($_POST['profession'] ?? '');
        $price      = (float)($_POST['price'] ?? 0);
        $rating     = (float)($_POST['rating'] ?? 0);

        if ($title === '' || $type === '' || $level === '' || $duration <= 0 || $price <= 0 || $rating <= 0) {
            json_response(['success' => false, 'error' => 'Заполните обязательные поля корректно'], 400);
        }

        $stmt = $pdo->prepare(
            "INSERT INTO courses (title, type, level, has_job, duration_months, profession, price, rating)
            VALUES (:title, :type, :level, :has_job, :duration, :profession, :price, :rating)"
        );
        $stmt->execute([
            ':title'      => $title,
            ':type'       => $type,
            ':level'      => $level,
            ':has_job'    => $has_job,
            ':duration'   => $duration,
            ':profession' => $profession,
            ':price'      => $price,
            ':rating'     => $rating,
        ]);

        $id = $pdo->lastInsertId('courses_id_seq');
        json_response(['success' => true, 'id' => $id]);
    }

    // ---------- UPDATE ----------
    if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id         = (int)($_POST['id'] ?? 0);
        $title      = trim($_POST['title'] ?? '');
        $type       = trim($_POST['type'] ?? '');
        $level      = trim($_POST['level'] ?? '');
        $has_job    = ($_POST['has_job'] ?? '') === 'yes';
        $duration   = (int)($_POST['duration'] ?? 0);
        $profession = trim($_POST['profession'] ?? '');
        $price      = (float)($_POST['price'] ?? 0);
        $rating     = (float)($_POST['rating'] ?? 0);

        if ($id <= 0) {
            json_response(['success' => false, 'error' => 'Укажите корректный ID'], 400);
        }

        $stmt = $pdo->prepare(
            "UPDATE courses
                SET title = :title,
                    type = :type,
                    level = :level,
                    has_job = :has_job,
                    duration_months = :duration,
                    profession = :profession,
                    price = :price,
                    rating = :rating
                WHERE id = :id"
        );
        $stmt->execute([
            ':id'         => $id,
            ':title'      => $title,
            ':type'       => $type,
            ':level'      => $level,
            ':has_job'    => $has_job,
            ':duration'   => $duration,
            ':profession' => $profession,
            ':price'      => $price,
            ':rating'     => $rating,
        ]);

        if ($stmt->rowCount() === 0) {
            json_response(['success' => false, 'error' => 'Курс с таким ID не найден'], 404);
        }

        json_response(['success' => true]);
    }

    // ---------- DELETE ----------
    if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = (int)($_POST['id'] ?? 0);

        if ($id <= 0) {
            json_response(['success' => false, 'error' => 'Укажите корректный ID'], 400);
        }

        $stmt = $pdo->prepare("DELETE FROM courses WHERE id = :id");
        $stmt->execute([':id' => $id]);

        if ($stmt->rowCount() === 0) {
            json_response(['success' => false, 'error' => 'Курс с таким ID не найден'], 404);
        }

        json_response(['success' => true]);
    }

    // ---------- STATS
    if ($action === 'stats') {
        // Общее количество курсов
        $total = $pdo->query("SELECT COUNT(*) AS cnt FROM courses")->fetch()['cnt'] ?? 0;

        // Средняя цена и длительность
        $row = $pdo->query("
            SELECT 
                COALESCE(AVG(price), 0)::numeric(12,2)   AS avg_price,
                COALESCE(AVG(duration_months), 0)::numeric(12,2) AS avg_duration
            FROM courses
        ")->fetch();
        $avg_price    = $row['avg_price'] ?? 0;
        $avg_duration = $row['avg_duration'] ?? 0;

        // Итоги по типам (GROUP BY)
        $by_type = $pdo->query("
            SELECT 
                type,
                COUNT(*) AS cnt,
                COALESCE(AVG(price), 0)::numeric(12,2) AS avg_price
            FROM courses
            GROUP BY type
        ")->fetchAll();

        // Перекрестный запрос: все сочетания пользователей и курсов (users × courses)
        // предположим, у тебя уже есть таблица users
        try {
            $cross = $pdo->query("
                SELECT COUNT(*) AS pairs
                FROM users u
                CROSS JOIN courses c
            ")->fetch();
            $pairs = $cross['pairs'] ?? 0;
        } catch (PDOException $e) {
            // если таблицы users нет или нет прав — просто 0
            $pairs = 0;
        }

        json_response([
            'success'       => true,
            'total_courses' => (int)$total,
            'avg_price'     => $avg_price,
            'avg_duration'  => $avg_duration,
            'by_type'       => $by_type,
            'user_course_pairs' => (int)$pairs,
        ]);
    }

    // Если action не распознали
    json_response(['success' => false, 'error' => 'Неизвестное действие'], 400);
}

// =================== HTML-режим ===================
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог курсов</title>
    <link rel="stylesheet" href="courses.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" />
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.2.0/css/solid.css">
    <!-- важно: относительный путь, файл лежит рядом с index.php -->
    <link rel="stylesheet" href="style.css">

    <link rel="stylesheet" type="text/css" href="css/animate.min.css">
    <link rel="stylesheet" type="text/css" href="css/animation.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap-select.min.css">


    <!-- Font -->
    <link rel="stylesheet" href="font/fonts.css">

    <!-- Icon -->
    <link rel="stylesheet" href="icon/style.css">

    <!-- Favicon -->
    <link rel="shortcut icon" href="images/favicon.png">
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
            <a class="nav-link active" href="/index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="/team.html">Our Team</a>
          </li>
          <li class="nav-item">
            <!-- пока временная ссылка, ты можешь поменять -->
            <a class="nav-link active" href="admin/add-video.php">Add Video (admin)</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="#">History</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link1 dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Catalog
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="/python.html"><img class="img-catalog" src="img/python.svg">Python</a></li>
              <li><a class="dropdown-item" href="#"><img class="img-catalog" src="img/typescript.svg">TypeScript</a></li>
              <li><a class="dropdown-item" href="#"><img class="img-catalog" src="img/ruby.svg">Ruby</a></li>
              <li><a class="dropdown-item" href="#"><img class="img-catalog" src="img/react.svg">React</a></li>
              <li><a class="dropdown-item" href="#"><img class="img-catalog" src="img/js.svg">JavaScript</a></li>
              <li><a class="dropdown-item" href="#"><img class="img-catalog" src="img/golang.svg">Golang</a></li>
              <li><a class="dropdown-item" href="#"><img class="img-catalog" src="img/java.svg">Java</a></li>
              <li><a class="dropdown-item" href="#"><img class="img-catalog" src="img/css.svg">CSS</a></li>
              <li><a class="dropdown-item" href="#"><img class="img-catalog" src="img/php.svg">PHP</a></li>
              <li><a class="dropdown-item" href="#"><img class="img-catalog" src="img/sql.svg">SQL</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="/settings.html">Settings</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="logout.php">Logout</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="courses.php">Все Курсы</a>
          </li>
        </ul>
      </div>
    </div>
  </div>
  </nav>
<div class="page">
    <header>
        <div class="search-bar">
            <span>🔍</span>
            <input id="searchInput" type="text" placeholder="Поиск курса по названию или профессии">
        </div>

        <div class="top-actions">
            <button class="btn secondary" id="btnShowAll">Отобразить данные</button>
            <button class="btn secondary" id="btnSearch">Поиск</button>
            <button class="btn secondary" id="btnCompute">Выполнить вычисление</button>

            <span style="font-size:12px;margin-left:auto;">Сортировка:</span>
            <select id="sortSelect">
                <option value="none">Без сортировки</option>
                <option value="priceAsc">Цена ↑</option>
                <option value="priceDesc">Цена ↓</option>
                <option value="durationAsc">Длительность ↑</option>
                <option value="durationDesc">Длительность ↓</option>
                <option value="ratingDesc">Рейтинг ↓</option>
            </select>
        </div>
    </header>

    <main>
        <aside class="sidebar">
            <div class="sidebar-section">
                <h3>Тип обучения на платформе</h3>
                <label><input type="checkbox" id="typeAll" checked> Выбрать все</label>
                <label><input type="checkbox" id="typeCourse"> Курс</label>
                <label><input type="checkbox" id="typeProfession"> Профессия</label>
            </div>

            <div class="sidebar-section">
                <div class="toggle-wrap">
                    <span>С трудоустройством</span>
                    <label style="font-size:11px;">
                        <input type="checkbox" id="hasJobToggle"> да
                    </label>
                </div>
            </div>

            <div class="sidebar-section">
                <h3>Уровень</h3>
                <label><input type="checkbox" id="levelAll" checked> Выбрать все</label>
                <label><input type="checkbox" id="levelBeginner"> Для новичков</label>
                <label><input type="checkbox" id="levelAdvanced"> Для продвинутых</label>
            </div>

            <div class="sidebar-section">
                <h3>Длительность</h3>
                <label>От, мес
                    <input type="number" id="durationFrom" value="0" min="0">
                </label>
                <label>До, мес
                    <input type="number" id="durationTo" value="24" min="0">
                </label>
            </div>

            <div class="sidebar-section">
                <h3>Профессия</h3>
                <input type="text" id="professionFilter" placeholder="Например, аналитик">
            </div>
        </aside>

        <section class="courses-wrapper">
            <div id="coursesContainer" class="courses-list"></div>

            <div class="panels">
                <div class="panel" id="crudPanel">
                    <h3>Управление записями (INSERT/UPDATE/DELETE)</h3>
                    <form id="courseForm">
                        <label> ID курса (для обновления/удаления)
                            <input type="number" id="formId" min="1" placeholder="Например, 1">
                        </label>
                        <label> Название
                            <input type="text" id="formTitle" placeholder="Новый курс">
                        </label>
                        <label> Тип
                            <select id="formType">
                                <option value="Курс">Курс</option>
                                <option value="Профессия">Профессия</option>
                            </select>
                        </label>
                        <label> Уровень
                            <select id="formLevel">
                                <option value="Для новичков">Для новичков</option>
                                <option value="Для продвинутых">Для продвинутых</option>
                            </select>
                        </label>
                        <label> С трудоустройством
                            <select id="formHasJob">
                                <option value="yes">Да</option>
                                <option value="no">Нет</option>
                            </select>
                        </label>
                        <label> Длительность, мес
                            <input type="number" id="formDuration" min="1" value="6">
                        </label>
                        <label> Профессия
                            <input type="text" id="formProfession" placeholder="Например, Data analyst">
                        </label>
                        <label> Цена
                            <input type="number" id="formPrice" min="0" value="100000">
                        </label>
                        <label> Рейтинг
                            <input type="number" id="formRating" min="1" max="5" step="0.1" value="4.5">
                        </label>
                    </form>

                    <div class="panel-actions">
                        <button class="btn secondary" id="btnAdd2">Добавить</button>
                        <button class="btn secondary" id="btnUpdate2">Обновить</button>
                        <button class="btn secondary" id="btnDelete2">Удалить</button>
                    </div>
                    <div id="crudMessage" style="margin-top:6px;font-size:11px;opacity:0.8;"></div>
                </div>

                <div class="panel" id="statsPanel">
                    <h3>Статистика</h3>
                    <div id="statsContent">
                        <p style="margin:0;font-size:11px;opacity:0.8;">
                            Нажми «Выполнить вычисление», чтобы посчитать статистику.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>

<script src="app.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
