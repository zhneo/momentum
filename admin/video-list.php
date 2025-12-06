<?php
require __DIR__ . '/../init.php';
require __DIR__ . '/../config/db.php';
?>
<!DOCTYPE html>
<html lang="en-US" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8">
    <title>Admin – Video List</title>

    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- Theme Style -->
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

            <!-- ЛЕВАЯ МЕНЮШКА -->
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
                                <a href="add-video.php" class="menu-item-button">
                                    <div class="icon"><i class="icon-play"></i></div>
                                    <div class="text">Add video</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="video-list.php" class="menu-item-button active">
                                    <div class="icon"><i class="icon-list"></i></div>
                                    <div class="text">Videos list</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="all_courses.php" class="menu-item-button">
                                    <div class="icon"><i class="icon-play"></i></div>
                                    <div class="text">All Courses</div>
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
                                <h3>Videos list</h3>
                                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                                    <li><a href="index.html"><div class="text-tiny">Dashboard</div></a></li>
                                    <li><i class="icon-chevron-right"></i></li>
                                    <li><div class="text-tiny">Videos</div></li>
                                    <li><i class="icon-chevron-right"></i></li>
                                    <li><div class="text-tiny">Videos list</div></li>
                                </ul>
                            </div>

                            <!-- БЛОК С СПИСКОМ ВИДЕО -->
                            <div class="wg-box">
                                <div class="title-box">
                                    <i class="icon-play"></i>
                                    <div class="body-text">
                                        Здесь ты можешь увидеть все видео, изменить их названия или удалить запись.
                                    </div>
                                </div>

                                <div class="flex items-center justify-between gap10 flex-wrap mb-14">
                                    <div class="wg-filter flex-grow">
                                        <form class="form-search" id="searchForm">
                                            <fieldset class="name">
                                                <input type="text"
                                                       placeholder="Поиск по названию..."
                                                       class=""
                                                       name="search"
                                                       id="searchInput">
                                            </fieldset>
                                            <div class="button-submit">
                                                <button type="submit"><i class="icon-search"></i></button>
                                            </div>
                                        </form>
                                    </div>
                                    <a class="tf-button style-1 w208" href="add-video.php">
                                        <i class="icon-plus"></i>Add new
                                    </a>
                                </div>

                                <div class="wg-table table-product-list">
                                    <ul class="table-title flex gap20 mb-14">
                                        <li><div class="body-title">Title</div></li>
                                        <li><div class="body-title">ID</div></li>
                                        <li><div class="body-title">Category</div></li>
                                        <li><div class="body-title">Created at</div></li>
                                        <li><div class="body-title">Actions</div></li>
                                    </ul>

                                    <!-- Список видео (AJAX) -->
                                    <ul class="flex flex-column" id="videos-list">
                                        <!-- сюда JS добавит <li> -->
                                    </ul>
                                </div>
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
function escapeHtml(str) {
    return $('<div>').text(str || '').html();
}

$(function () {
    const $list  = $('#videos-list');
    const $searchForm = $('#searchForm');
    const $searchInput = $('#searchInput');

    function loadVideos() {
        $.getJSON('videos_api.php?action=list', function (resp) {
            $list.empty();

            if (!resp.success) {
                $list.append(
                    '<li class="product-item gap14"><div class="body-text text-danger">Ошибка загрузки списка.</div></li>'
                );
                return;
            }

            let videos = resp.videos || [];

            // простейший поиск по title на клиенте
            const q = $searchInput.val().trim().toLowerCase();
            if (q !== '') {
                videos = videos.filter(v => (v.title || '').toLowerCase().includes(q));
            }

            if (videos.length === 0) {
                $list.append(
                    '<li class="product-item gap14"><div class="body-text">Видео пока нет.</div></li>'
                );
                return;
            }

            videos.forEach(function (v) {
                const li = `
<li class="product-item gap14" data-id="${v.id}">
    <div class="flex items-center justify-between gap20 flex-grow">
        <div class="name" style="min-width: 260px;">
            <input type="text"
                   class="input-title"
                   value="${escapeHtml(v.title)}"
                   style="width:100%; padding:4px 8px; border:1px solid #ddd; border-radius:6px; font-size:13px;">
        </div>
        <div class="body-text">#${v.id}</div>
        <div class="body-text">${escapeHtml(v.category || '')}</div>
        <div class="body-text">${escapeHtml(v.created_at || '')}</div>
        <div class="list-icon-function">
            <button type="button"
                    class="item edit btn-save-title"
                    title="Сохранить название"
                    style="border:none;background:none;cursor:pointer;">
                <i class="icon-edit-3"></i>
            </button>
            <button type="button"
                    class="item trash btn-delete-video"
                    title="Удалить видео"
                    style="border:none;background:none;cursor:pointer;">
                <i class="icon-trash-2"></i>
            </button>
        </div>
    </div>
</li>`;
                $list.append(li);
            });
        });
    }

    // загрузка при старте
    loadVideos();

    // поиск по Enter/кнопке
    $searchForm.on('submit', function (e) {
        e.preventDefault();
        loadVideos();
    });

    // клик по "Удалить"
    $(document).on('click', '.btn-delete-video', function () {
        const $li = $(this).closest('li.product-item');
        const id  = $li.data('id');

        if (!confirm('Удалить видео #' + id + '?')) return;

        $.post('videos_api.php?action=delete', { id: id }, function (resp) {
            if (resp.success) {
                $li.remove();
            } else {
                alert(resp.error || 'Ошибка при удалении.');
            }
        }, 'json').fail(function () {
            alert('Ошибка сети или сервера при удалении.');
        });
    });

    // клик по "Сохранить название"
    $(document).on('click', '.btn-save-title', function () {
        const $li    = $(this).closest('li.product-item');
        const id     = $li.data('id');
        const title  = $li.find('.input-title').val().trim();

        if (title === '') {
            alert('Название не может быть пустым');
            return;
        }

        $.post('videos_api.php?action=update_title', { id: id, title: title }, function (resp) {
            if (resp.success) {
                alert('Название обновлено');
            } else {
                alert(resp.error || 'Ошибка при обновлении.');
            }
        }, 'json').fail(function () {
            alert('Ошибка сети или сервера при обновлении.');
        });
    });
});
</script>
</body>
</html>
