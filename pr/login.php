<?php
include 'db.php';

$err = '';

if ($_POST) {
    extract($_POST);
    // Проверка на админа из Варианта 5
    if ($login === 'Admin26' && $pass === 'Demo20') {
        $_SESSION['admin'] = true;
        header("Location: admin.php");
        exit;
    }
    // Проверка пользователя
    $stmt = $db->prepare("SELECT * FROM users WHERE login = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['pass'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fio'] = $user['fio'];
        header("Location: cabinet.php");
        exit;
    } else {
        $err = "Неправильный логин или пароль";
    }
}
include 'header.php';
?>
<form method="POST">
    <h2>Вход</h2>
    <?php if ($err): ?><p style="color:red;"><?=$err?></p><?php endif; ?>
    <input name="login" required placeholder="Логин">
    <input name="pass" type="password" required placeholder="Пароль">
    <button>Войти</button>
</form>
