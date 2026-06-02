<?php 
include 'db.php';


if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$err = '';
if ($_POST) {
    extract($_POST);
    // Валидация даты в формате ДД.ММ.ГГГГ
    if (preg_match('/^\d{2}\.\d{2}\.\d{4}$/', $date)) {
        // Преобразуем ДД.ММ.ГГГГ в формат MySQL (ГГГГ-ММ-ДД)
        $mysql_date = date('Y-m-d', strtotime($date));
        
        $stmt = $db->prepare("INSERT INTO apps (user_id, course_id, start_date, payment_method) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $course_id, $mysql_date, $pay]);
        header("Location: cabinet.php");
        exit;
    } else {
        $err = "Неверный формат даты! Используйте ДД.ММ.ГГГГ";
    }
}

// Получаем курсы для выпадающего списка
$courses = $db->query("SELECT * FROM courses")->fetchAll();
include 'header.php';
?>
<form method="POST">
    <h2>Новая заявка</h2>
    <?php if ($err): ?><p style="color:red;"><?=$err?></p><?php endif; ?>
    
    <label>Выберите курс:</label>
    <select name="course_id">
        <?php foreach ($courses as $c): ?>
            <option value="<?=$c['id']?>"><?=$c['title']?></option>
        <?php endforeach; ?>
    </select>
    
    <input name="date" required placeholder="Дата старта (ДД.ММ.ГГГГ)">
    
    <label>Способ оплаты:</label>
    <select name="pay">
        <option>Банковская карта</option>
        <option>Безналичный расчет</option>
    </select>
    
    <button>Отправить на согласование</button>
</form>
