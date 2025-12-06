<?php
require __DIR__ . '/init.php';
require __DIR__ . '/config/db.php';

// сообщения об ошибках (для не-AJAX варианта)
$su_error = '';
$si_error = '';

// детектор AJAX
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
    && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_type = $_POST['form_type'] ?? '';

    // SIGN UP (регистрация)
    if ($form_type === 'signup') {
        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $email === '' || $password === '') {
            $su_error = 'Заполните все поля';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $su_error = 'Некорректный email';
        } elseif (strlen($password) < 6) {
            $su_error = 'Пароль должен быть не менее 6 символов';
        } else {
            // проверяем, нет ли уже такого email
            $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
            $stmt->execute([':email' => $email]);
            $exists = $stmt->fetch();

            if ($exists) {
                $su_error = 'Пользователь с таким email уже существует';
            } else {
                // хэшируем пароль
                $hash = password_hash($password, PASSWORD_DEFAULT);

                // сохраняем в БД, сразу забираем id
                $stmt = $pdo->prepare(
                    'INSERT INTO users (username, email, password_hash)
                     VALUES (:username, :email, :password_hash)
                     RETURNING id'
                );
                $stmt->execute([
                    ':username'      => $username,
                    ':email'         => $email,
                    ':password_hash' => $hash,
                ]);

                $user_id = $stmt->fetchColumn();

                // создаём сессию
                $_SESSION['user_id']  = $user_id;
                $_SESSION['username'] = $username;
                $_SESSION['email']    = $email;

                if ($isAjax) {
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode([
                        'success'  => true,
                        'redirect' => 'index.php',
                    ], JSON_UNESCAPED_UNICODE);
                    exit;
                }

                // обычный (не-AJAX) вариант
                header('Location: index.php');
                exit;
            }
        }

        // если есть ошибка и это AJAX — отдаем JSON и выходим
        if ($su_error && $isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error'   => $su_error,
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    // SIGN IN (вход)
    if ($form_type === 'signin') {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $si_error = 'Введите email и пароль';
        } else {
            $stmt = $pdo->prepare(
                'SELECT id, username, email, password_hash
                 FROM users
                 WHERE email = :email
                 LIMIT 1'
            );
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                // успешный вход
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email']    = $user['email'];

                if ($isAjax) {
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode([
                        'success'  => true,
                        'redirect' => 'index.php',
                    ], JSON_UNESCAPED_UNICODE);
                    exit;
                }

                header('Location: index.php');
                exit;
            } else {
                $si_error = 'Неверный email или пароль';
            }
        }

        if ($si_error && $isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error'   => $si_error,
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Page | Momentum</title>
    <link rel="icon" type="image/png" href="/img/momentum_1.png">

    <!-- Иконки -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
    />

    <!-- Подключаем CSS -->
    <link rel="stylesheet" href="Logincss.css" />
  </head>

  <body>
    <!-- Переключатель -->
    <input type="checkbox" id="toggle" />

    <div class="container">
      <div class="form-container sign-up">
        <!-- ФОРМА РЕГИСТРАЦИИ -->
        <form id="signupForm" method="post" action="login.php">
          <h1>Create Account</h1>
          <div class="social-icons">
            <a href="#" class="icon"><i class="fa-brands fa-google-plus-g"></i></a>
            <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
            <a href="#" class="icon"><i class="fa-brands fa-linkedin-in"></i></a>
          </div>
          <span>or use your email for registration</span>

          <input type="text" name="username" placeholder="Name" required />
          <input type="email" name="email" placeholder="Email" required />
          <input type="password" name="password" placeholder="Password" required minlength="6" />

          <!-- скрытое поле, чтобы понимать, что это signup -->
          <input type="hidden" name="form_type" value="signup">

          <button type="submit">Sign Up</button>

          <!-- место под ошибку регистрации (AJAX) -->
          <div id="su_error_ajax" class="error" style="color: red; margin-top: 10px;"></div>

          <!-- fallback-ошибка от PHP при обычной отправке -->
          <?php if ($su_error): ?>
            <div class="error" style="color: red; margin-top: 10px;">
              <?= htmlspecialchars($su_error) ?>
            </div>
          <?php endif; ?>
        </form>
      </div>

      <div class="form-container sign-in">
        <!-- ФОРМА ВХОДА -->
        <form id="signinForm" method="post" action="login.php">
          <h1>Sign In</h1>
          <div class="social-icons">
            <a href="#" class="icon"><i class="fa-brands fa-google-plus-g"></i></a>
            <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
            <a href="#" class="icon"><i class="fa-brands fa-linkedin-in"></i></a>
          </div>
          <span>or use your email password</span>

          <input type="email" name="email" placeholder="Email" required />
          <input type="password" name="password" placeholder="Password" required />

          <a href="#">Forget Your Password?</a>

          <input type="hidden" name="form_type" value="signin">

          <button type="submit">Sign In</button>

          <!-- место под ошибку входа (AJAX) -->
          <div id="si_error_ajax" class="error" style="color: red; margin-top: 10px;"></div>

          <!-- fallback-ошибка от PHP при обычной отправке -->
          <?php if ($si_error): ?>
            <div class="error" style="color: red; margin-top: 10px;">
              <?= htmlspecialchars($si_error) ?>
            </div>
          <?php endif; ?>
        </form>
      </div>

      <div class="toggle-container">
        <div class="toggle">
          <div class="toggle-panel toggle-left">
            <h1>Welcome Back!</h1>
            <p>Enter your personal details to use all of site features</p>
            <label for="toggle" class="hidden">Sign In</label>
          </div>
          <div class="toggle-panel toggle-right">
            <h1>Hello, Friend!</h1>
            <p>Register with your personal details to use all of site features</p>
            <label for="toggle" class="hidden">Sign Up</label>
          </div>
        </div>
      </div>
    </div>

    <!-- JS для AJAX-отправки форм -->
    <script>
    document.addEventListener('DOMContentLoaded', () => {
      function attachAjaxForm(formId, errorBoxId) {
        const form = document.getElementById(formId);
        if (!form) return;

        const errorBox = document.getElementById(errorBoxId);

        form.addEventListener('submit', async (e) => {
          e.preventDefault(); // не даем форме перезагружать страницу

          if (errorBox) errorBox.textContent = '';

          const formData = new FormData(form);

          try {
            const res = await fetch(form.action, {
              method: 'POST',
              body: formData,
              headers: {
                'X-Requested-With': 'XMLHttpRequest' // чтобы PHP понял, что это AJAX
              }
            });

            // пробуем распарсить JSON
            const data = await res.json();

            if (data.success) {
              // если сервер прислал redirect — используем его
              if (data.redirect) {
                window.location.href = data.redirect;
              } else {
                window.location.href = 'index.php';
              }
            } else {
              if (errorBox) {
                errorBox.textContent = data.error || 'Произошла ошибка. Попробуйте ещё раз.';
              } else {
                alert(data.error || 'Произошла ошибка.');
              }
            }
          } catch (err) {
            console.error(err);
            if (errorBox) {
              errorBox.textContent = 'Ошибка сети или сервера. Попробуйте ещё раз.';
            } else {
              alert('Ошибка сети или сервера.');
            }
          }
        });
      }

      attachAjaxForm('signupForm', 'su_error_ajax');
      attachAjaxForm('signinForm', 'si_error_ajax');
    });
    </script>
  </body>
</html>
