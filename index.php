<?php
$users_file = __DIR__ . '/users.txt';

// Функція для перевірки обліковки
function check_credentials($login, $password, $users_file) {
    if (!is_readable($users_file)) {
        return false; // файл недоступний
    }

    $lines = file($users_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Кожен рядок має формат: login:password
        $parts = explode(':', $line, 2);
        if (count($parts) < 2) continue;
        $u = trim($parts[0]);
        $p = trim($parts[1]);
        if ($u === $login && $p === $password) {
            return true;
        }
    }
    return false;
}

// Обробка POST-запиту
$login_result = null; // null - ще не надіслано, true - успішно, false - помилка
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Отримуємо значення з форми, захищаємо від зайвих пробілів
    $login = isset($_POST['login']) ? trim($_POST['login']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if ($login === '' || $password === '') {
        $login_result = false;
        $error_msg = 'Будь ласка, введіть і логін, і пароль';
    } else {
        // Перевіряємо у файлі
        if (check_credentials($login, $password, $users_file)) {
            $login_result = true;
        } else {
            $login_result = false;
            $error_msg = 'Невірний логін або пароль';
        }
    }
}
?>

<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <title>Логін</title>
    <style>
    body { 
    font-family: Arial, sans-serif; 
    padding: 20px; 
    max-width: 600px; 
    }
    .form { 
    margin-top: 20px; 
    }
    .error { 
    color: white; 
    background: #e74c3c; 
    padding: 8px; 
    border-radius: 4px; 
    }
    .success { 
    color: white; 
    background: #2ecc71; 
    padding: 8px; 
    border-radius: 4px; 
    }
    label { 
    display:block; 
    margin-top:10px; 
    }
    input { 
    padding:8px; 
    width:100%; 
    box-sizing:border-box; 
    }
    button { 
    margin-top:12px; 
    padding:8px 12px; 
    }
    </style>
</head>
<body>
    <h1>Форма логіну</h1>

    <?php if ($login_result === true): ?>
        <div class="success">Ви залогінені</div>
    <?php elseif ($login_result === false): ?>
        <div class="error"><?php echo htmlspecialchars($error_msg, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="post" class="form" action="">
        <label for="login">Логін:</label>
        <input id="login" name="login" type="text" required>

        <label for="password">Пароль:</label>
        <input id="password" name="password" type="password" required>

        <button type="submit">Увійти</button>
    </form>
</body>
</html>