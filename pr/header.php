<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <!-- Мета-тег для правильного масштаба на смартфонах (390x844) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Учусь.РФ</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fafafa;
            margin: 0; padding: 10px;
            display: flex; flex-direction: column; align-items: center;
        }
        nav { margin-bottom: 15px; }
        nav a { margin: 0 10px; text-decoration: none; color: #007bff; }
        
        /* Стилизация форм */
        form, .container {
            background: white; padding: 15px; border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            width: 100%; max-width: 360px; box-sizing: border-box;
        }
        input, select, button, textarea {
            width: 100%; padding: 10px; margin: 8px 0;
            border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;
        }
        /* Микроанимация кнопок при наведении */
        button {
            background: #007bff; color: white; border: none; cursor: pointer;
            transition: background 0.3s ease, transform 0.1s;
        }
        button:hover { background: #0056b3; }
        button:active { transform: scale(0.98); }

        /* Адаптив под мобильный (390px) */
        @media (max-width: 390px) {
            body { padding: 5px; }
            form, .container { box-shadow: none; width: 100%; }
        }
    </style>
</head>
<body>
<nav>
    <a href="index.php">Заявка</a> | 
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="cabinet.php">Личный кабинет</a> | 
        <a href="logout.php" style="color:red;">Выйти</a>
    <?php elseif (isset($_SESSION['admin'])): ?>
        <a href="admin.php">Админка</a> | 
        <a href="logout.php" style="color:red;">Выйти</a>
    <?php else: ?>
        <a href="login.php">Войти</a> | 
        <a href="reg.php">Регистрация</a>
    <?php endif; ?>
</nav>
