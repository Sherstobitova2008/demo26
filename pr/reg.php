<?php 
include 'db.php';


$err = '';

if ($_POST) {
    extract($_POST);
    // 1. Валидация логина (латиница и цифры, от 6 символов)
    if (!preg_match('/^[a-zA-Z0-9]{6,}$/', $login)) {
        $err = "Логин должен быть от 6 символов (только латиница и цифры)";
    // 2. Валидация пароля (минимум 8 символов)
    } elseif (strlen($pass) < 8) {
        $err = "Пароль должен быть не менее 8 символов";
    // 3. Валидация телефона (любой базовый формат)
    } elseif (empty($phone)) {
        $err = "Заполните телефон";
    } else {
        // Проверяем уникальность логина
        $stmt = $db->prepare("SELECT id FROM users WHERE login = ?");
        $stmt->execute([$login]);
        if ($stmt->fetch()) {
            $err = "Этот логин уже занят!";
        } else {
            // Безопасная запись хэша пароля
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO users (login, pass, fio, phone, email) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$login, $hash, $fio, $phone, $email]);
            header("Location: login.php");
            exit;
        }
    }
}
include 'header.php';
?>
<form method="POST">
    <h2>Регистрация</h2>
    <?php if ($err): ?><p style="color:red;"><?=$err?></p><?php endif; ?>
    <input name="login" required placeholder="Логин (латиница, мин. 6 симв.)">
    <input name="pass" type="password" required placeholder="Пароль (мин. 8 симв.)">
    <input name="fio" required placeholder="ФИО">
    <input name="phone" required placeholder="Телефон">
    <input name="email" type="email" required placeholder="Email">
    <button>Зарегистрироваться</button>
</form>
