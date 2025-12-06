<?php
// admin/videos_api.php

require __DIR__ . '/../init.php';
require __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

/**
 * ACTION: list
 * Список видео (для админки и для index.php с фильтром по категории)
 * GET-параметр ?category=Front-End | Back-End | all
 */
if ($action === 'list') {
    try {
        $category = trim($_GET['category'] ?? '');

        $sql = "
            SELECT 
                v.id,
                v.title,
                v.description,
                v.category,           -- старый текстовый столбец
                v.video_url,
                v.video_path,
                v.preview_path,
                v.created_at,
                v.category_id,
                c.name AS category_name
            FROM videos v
            LEFT JOIN categories c ON v.category_id = c.id
        ";

        $where  = [];
        $params = [];

        if ($category !== '' && $category !== 'all') {
            $where[] = "(c.name = :cat OR v.category = :cat)";
            $params[':cat'] = $category;
        }

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY v.id DESC';

        if ($params) {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        } else {
            $stmt = $pdo->query($sql);
        }

        $rows = $stmt->fetchAll();

        $videos = [];
        foreach ($rows as $row) {
            $row['category_label'] = $row['category_name']
                ?? $row['category']
                ?? 'Без категории';
            $videos[] = $row;
        }

        echo json_encode([
            'success' => true,
            'videos'  => $videos,
        ], JSON_UNESCAPED_UNICODE);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error'   => 'Ошибка БД: ' . $e->getMessage(),
        ], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

/**
 * ACTION: create
 * Создание видео (через AJAX из admin/add-video.php)
 */
if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $title       = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $video_url   = trim($_POST['video_url'] ?? '');
        $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;

        if ($title === '') {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error'   => 'Введите название видео',
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // Папки в ВЕБЕ (как будут в src атрибутах)
        $videosUrlDir  = 'uploads/videos/';
        $previewUrlDir = 'uploads/previews/';

        // Папки на диске
        $videosDiskDir  = dirname(__DIR__) . '/' . $videosUrlDir;
        $previewDiskDir = dirname(__DIR__) . '/' . $previewUrlDir;

        if (!is_dir($videosDiskDir)) {
            mkdir($videosDiskDir, 0777, true);
        }
        if (!is_dir($previewDiskDir)) {
            mkdir($previewDiskDir, 0777, true);
        }

        $video_path   = null;
        $preview_path = null;

        // ===== ЗАГРУЗКА ВИДЕО-ФАЙЛА (поле name="video_file") =====
        if (!empty($_FILES['video_file']['tmp_name'])) {
            $ext = pathinfo($_FILES['video_file']['name'], PATHINFO_EXTENSION);
            $ext = strtolower($ext ?: 'mp4');

            $filename = 'video_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;

            $targetDisk = $videosDiskDir . $filename;   // на диске
            $targetUrl  = $videosUrlDir . $filename;    // в БД / для src

            if (move_uploaded_file($_FILES['video_file']['tmp_name'], $targetDisk)) {
                $video_path = $targetUrl;
            }
        }

        // ===== ЗАГРУЗКА ПРЕВЬЮ (поле name="preview_file") =====
        if (!empty($_FILES['preview_file']['tmp_name'])) {
            $ext = pathinfo($_FILES['preview_file']['name'], PATHINFO_EXTENSION);
            $ext = strtolower($ext ?: 'jpg');

            $filename = 'preview_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;

            $targetDisk = $previewDiskDir . $filename;
            $targetUrl  = $previewUrlDir . $filename;

            if (move_uploaded_file($_FILES['preview_file']['tmp_name'], $targetDisk)) {
                $preview_path = $targetUrl;
            }
        }

        // запись в БД
        $stmt = $pdo->prepare("
            INSERT INTO videos (title, description, video_url, video_path, preview_path, category_id)
            VALUES (:title, :description, :video_url, :video_path, :preview_path, :category_id)
        ");
        $stmt->execute([
            ':title'        => $title,
            ':description'  => $description,
            ':video_url'    => $video_url ?: null,
            ':video_path'   => $video_path,
            ':preview_path' => $preview_path,
            ':category_id'  => $category_id,
        ]);

        $newId = $pdo->lastInsertId('videos_id_seq');

        echo json_encode([
            'success' => true,
            'id'      => (int)$newId,
        ], JSON_UNESCAPED_UNICODE);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error'   => 'Ошибка БД: ' . $e->getMessage(),
        ], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

/**
 * ACTION: delete
 */
if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Некорректный ID'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT video_path, preview_path FROM videos WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        if (!$row) {
            http_response_code(404);
            echo json_encode(['success' => false, 'error' => 'Видео не найдено'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // удаляем файлы, если есть
        foreach (['video_path', 'preview_path'] as $field) {
            if (!empty($row[$field])) {
                $fileOnDisk = dirname(__DIR__) . '/' . ltrim($row[$field], '/');
                if (is_file($fileOnDisk)) {
                    @unlink($fileOnDisk);
                }
            }
        }

        $stmt = $pdo->prepare("DELETE FROM videos WHERE id = :id");
        $stmt->execute([':id' => $id]);

        echo json_encode(['success' => true], JSON_UNESCAPED_UNICODE);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error'   => 'Ошибка БД: ' . $e->getMessage(),
        ], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

/**
 * ACTION: update_title
 */
if ($action === 'update_title' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id    = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');

    if ($id <= 0 || $title === '') {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'ID или title некорректны'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    try {
        $stmt = $pdo->prepare("UPDATE videos SET title = :title WHERE id = :id");
        $stmt->execute([
            ':title' => $title,
            ':id'    => $id,
        ]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['success' => false, 'error' => 'Видео не найдено'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        echo json_encode(['success' => true], JSON_UNESCAPED_UNICODE);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error'   => 'Ошибка БД: ' . $e->getMessage(),
        ], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

// неизвестное действие
http_response_code(400);
echo json_encode(['success' => false, 'error' => 'Неизвестное действие'], JSON_UNESCAPED_UNICODE);
exit;
