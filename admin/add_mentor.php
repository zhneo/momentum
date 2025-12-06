<?php
require __DIR__ . '/../init.php';
require __DIR__ . '/../config/db.php';

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = trim($_POST['name'] ?? '');
    $speciality = trim($_POST['speciality'] ?? '');

    if ($name === '') {
        $error = "Введите имя ментора.";
    } else {
        $avatarPath = null;

        // Если загружается аватар
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['avatar'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','webp'];

            if (!in_array($ext, $allowed)) {
                $error = "Разрешены только jpg, jpeg, png, webp";
            } else {
                $uploadDir = __DIR__ . '/../uploads/mentors';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

                $newName = uniqid("mentor_", true) . "." . $ext;
                $fullPath = $uploadDir . '/' . $newName;
                move_uploaded_file($file['tmp_name'], $fullPath);

                $avatarPath = '/uploads/mentors/' . $newName;
            }
        }

        if (!$error) {
            $stmt = $pdo->prepare("
                INSERT INTO mentors (name, speciality, avatar)
                VALUES (:name, :speciality, :avatar)
            ");
            $stmt->execute([
                ':name'       => $name,
                ':speciality' => $speciality,
                ':avatar'     => $avatarPath,
            ]);

            $success = "Ментор успешно добавлен!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Mentor</title>

    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container mt-5">
    <h2 class="mb-4">Добавить Ментора</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="card p-4">

        <div class="mb-3">
            <label class="form-label">Имя *</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Специальность</label>
            <input type="text" name="speciality" class="form-control" placeholder="Например: Python Developer">
        </div>

        <div class="mb-3">
            <label class="form-label">Аватар (опционально)</label>
            <input type="file" name="avatar" class="form-control" accept="image/*">
        </div>

        <button class="btn btn-primary">Добавить</button>
    </form>
</div>

</body>
</html>
