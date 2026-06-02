<?php
include 'db.php';
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }

// Обновление статуса
if (isset($_GET['id']) && isset($_GET['status'])) {
    $stmt = $db->prepare("UPDATE apps SET status = ? WHERE id = ?");
    $stmt->execute([$_GET['status'], $_GET['id']]);
}

// Фильтрация
$filter = $_GET['f'] ?? '%';

// Сортировка по дате (Новые / Старые)
$sort = $_GET['s'] === 'desc' ? 'DESC' : 'ASC';

$stmt = $db->prepare("
    SELECT a.*, u.fio, c.title 
    FROM apps a 
    JOIN users u ON a.user_id = u.id 
    JOIN courses c ON a.course_id = c.id 
    WHERE a.status LIKE ?
    ORDER BY a.start_date $sort
");
$stmt->execute([$filter]);
$all_apps = $stmt->fetchAll();

include 'header.php';
?>
<div class="container" style="max-width: 600px;">
    <h2>Панель администратора</h2>
    
    <!-- Фильтры -->
    <p>
        Фильтр: 
        <a href="?f=%">Все</a> | 
        <a href="?f=Новая">Новые</a> | 
        <a href="?f=Обучение завершено">Завершенные</a>
    </p>
    <p>
        Сортировка даты: 
        <a href="?s=asc">По возрастанию</a> | 
        <a href="?s=desc">По убыванию</a>
    </p>

    <!-- Таблица заявок -->
    <table border="1" style="width:100%; border-collapse:collapse; margin-top:10px;">
        <tr>
            <th>ФИО</th>
            <th>Курс</th>
            <th>Статус</th>
            <th>Действия</th>
        </tr>
        <?php foreach($all_apps as $app): ?>
        <tr>
            <td><?=htmlspecialchars($app['fio'])?></td>
            <td><?=$app['title']?></td>
            <td><b><?=$app['status']?></b></td>
            <td>
                <!-- Изменение статусов на новые значения Варианта 5 -->
                <a href="?id=<?=$app['id']?>&status=Идет обучение">В учебу</a> | 
                <a href="?id=<?=$app['id']?>&status=Обучение завершено">Завершить</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
