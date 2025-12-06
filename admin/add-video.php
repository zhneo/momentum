<?php
// admin/add-video.php
require __DIR__ . '/../init.php';
require __DIR__ . '/../config/db.php';

if (!is_logged_in()) {
    header('Location: /login.php');
    exit;
}

$catStmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
$categories = $catStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en-US" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8">
    <title>Admin – Add Video (AJAX)</title>

    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <link rel="stylesheet" type="text/css" href="css/animate.min.css">
    <link rel="stylesheet" type="text/css" href="css/animation.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap-select.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">

    <!-- Font -->
    <link rel="stylesheet" href="font/fonts.css">

    <!-- Icon -->
    <link rel="stylesheet" href="icon/style.css">

    <!-- Favicon -->
    <link rel="shortcut icon" href="images/favicon.png">
</head>

<body class="body">
<div id="wrapper">
    <div id="page">
        <div class="layout-wrap">

            <!-- ЛЕВАЯ МЕНЮШКА, как в video-list.php -->
            <div class="section-menu-left">
                <div class="box-logo">
                    <a href="index.html" id="site-logo-inner">
                        <img id="logo_header" src="images/momentum_1.png" width="75px">
                    </a>
                    <div class="button-show-hide">
                        <i class="icon-menu-left"></i>
                    </div>
                </div>
                <div class="center">
                    <div class="center-item">
                        <div class="center-heading">Main</div>
                        <ul class="menu-list">
                            <li class="menu-item">
                                <a href="index.html" class="menu-item-button">
                                    <div class="icon"><i class="icon-grid"></i></div>
                                    <div class="text">Dashboard</div>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="center-item">
                        <div class="center-heading">Video management</div>
                        <ul class="menu-list">
                            <li class="menu-item">
                                <a href="add-video.php" class="menu-item-button active">
                                    <div class="icon"><i class="icon-play"></i></div>
                                    <div class="text">Add video</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="video-list.php" class="menu-item-button">
                                    <div class="icon"><i class="icon-list"></i></div>
                                    <div class="text">Videos list</div>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /section-menu-left -->

            <!-- ПРАВАЯ ЧАСТЬ -->
            <div class="section-content-right">
                <!-- header-dashboard -->
                <div class="header-dashboard">
                    <div class="wrap">
                        <div class="header-left">
                            <a href="index.html">
                                <img id="logo_header_mobile" alt="" src="images/logo/logo.png">
                            </a>
                            <div class="button-show-hide">
                                <i class="icon-menu-left"></i>
                            </div>
                            <form class="form-search flex-grow">
                                <fieldset class="name">
                                    <input type="text" placeholder="Search here..." class="show-search" name="searchTop">
                                </fieldset>
                                <div class="button-submit">
                                    <button type="button"><i class="icon-search"></i></button>
                                </div>
                            </form>
                        </div>
                        <div class="header-grid">
                            <div class="header-item button-dark-light">
                                <i class="icon-moon"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /header-dashboard -->

                <!-- main-content -->
                <div class="main-content">
                    <div class="main-content-inner">
                        <div class="main-content-wrap">
                            <div class="flex items-center flex-wrap justify-between gap20 mb-27">
                                <h3>Add new video</h3>
                                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                                    <li><a href="index.html"><div class="text-tiny">Dashboard</div></a></li>
                                    <li><i class="icon-chevron-right"></i></li>
                                    <li><div class="text-tiny">Videos</div></li>
                                    <li><i class="icon-chevron-right"></i></li>
                                    <li><div class="text-tiny">Add video</div></li>
                                </ul>
                            </div>

                            <div class="wg-box">
                                <div class="title-box">
                                    <i class="icon-play"></i>
                                    <div class="body-text">
                                        Добавь новое видео. Можно указать ссылку (YouTube и т.п.) или загрузить файл.
                                        Категория берётся из таблицы <code>categories</code>.
                                    </div>
                                </div>

                                <form id="videoForm" class="form-add-video" enctype="multipart/form-data">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="body-title mb-6">Title *</label>
                                            <input type="text" name="title" class="form-control" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="body-title mb-6">Category (из таблицы categories)</label>
                                            <select name="category_id" class="form-select">
                                                <option value="">Без категории</option>
                                                <?php foreach ($categories as $cat): ?>
                                                    <option value="<?= (int)$cat['id'] ?>">
                                                        <?= htmlspecialchars($cat['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="col-12">
                                            <label class="body-title mb-6">Description</label>
                                            <textarea name="description" rows="3" class="form-control"></textarea>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="body-title mb-6">Video URL (например, YouTube)</label>
                                            <input type="url" name="video_url" class="form-control" placeholder="https://...">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="body-title mb-6">
                                                Video file (mp4, опционально) — если не укажешь ссылку
                                            </label>
                                            <input type="file" name="video_file" class="form-control" accept="video/mp4,video/*">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="body-title mb-6">Preview image (обложка, jpg/png)</label>
                                            <input type="file" id="preview_file" name="preview_file" class="form-control" accept="image/*">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="body-title mb-6">Preview preview 😊</label>
                                            <div style="border:1px dashed #ccc;border-radius:8px;padding:8px;max-width:260px;">
                                                <img id="previewImage"
                                                     src=""
                                                     alt="Preview"
                                                     style="max-width:100%;display:block;">
                                                <div class="body-text" style="font-size:12px;opacity:0.6;">
                                                    Картинка появится после выбора файла.
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4 flex items-center gap10">
                                        <button type="submit" class="tf-button style-1">
                                            <i class="icon-plus"></i>Save video (AJAX)
                                        </button>
                                        <div id="formStatus" class="body-text" style="margin-left:10px;"></div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="bottom-page">
                        <div class="body-text">Admin panel – Momentum</div>
                    </div>
                </div>
                <!-- /main-content -->
            </div>
            <!-- /section-content-right -->
        </div>
    </div>
</div>

<!-- JS -->
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/bootstrap-select.min.js"></script>
<script src="js/zoom.js"></script>
<script src="js/theme-settings.js"></script>
<script src="js/main.js"></script>

<script>
// Предпросмотр превью-картинки
document.addEventListener('DOMContentLoaded', function () {
    const previewInput = document.getElementById('preview_file');
    const previewImage = document.getElementById('previewImage');
    const form = document.getElementById('videoForm');
    const statusBox = document.getElementById('formStatus');

    if (previewInput && previewImage) {
        previewInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) {
                previewImage.src = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = function (ev) {
                previewImage.src = ev.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    // Отправка формы через AJAX (fetch + FormData)
    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        statusBox.textContent = 'Сохраняем...';
        statusBox.style.color = '#555';

        const formData = new FormData(form);

        try {
            const response = await fetch('videos_api.php?action=create', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (!data.success) {
                statusBox.textContent = data.error || 'Ошибка при сохранении.';
                statusBox.style.color = 'red';
                return;
            }

            statusBox.textContent = 'Видео успешно сохранено! ID: ' + data.id;
            statusBox.style.color = 'green';

            // очистить форму
            form.reset();
            if (previewImage) {
                previewImage.src = '';
            }
        } catch (err) {
            console.error(err);
            statusBox.textContent = 'Ошибка сети или сервера.';
            statusBox.style.color = 'red';
        }
    });
});
</script>
</body>
</html>
