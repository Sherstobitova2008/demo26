<?php 
include 'db.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

// Обработка отзыва
if (isset($_POST['app_id']) && isset($_POST['review'])) {
    $stmt = $db->prepare("UPDATE apps SET review = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([$_POST['review'], $_POST['app_id'], $_SESSION['user_id']]);
}

// Получаем заявки текущего пользователя
$stmt = $db->prepare("SELECT a.*, c.title FROM apps a JOIN courses c ON a.course_id = c.id WHERE a.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$apps = $stmt->fetchAll();

include 'header.php';
?>

<!-- 1. СЛАЙДЕР С КНОПКАМИ И ТАЙМЕРОМ (Требование Модуля 2) -->
<div class="container" style="text-align:center; margin-bottom: 20px;">
    <h3>Рекомендуемые направления</h3>
    <div style="position:relative; width:100%; height:150px; overflow:hidden; border-radius:8px;">
        <img id="slide" src="img1.jpg" style="width:100%; height:100%; object-fit:cover;">
        <!-- Кнопки Назад/Вперед -->
        <button onclick="prevSlide()" style="position:absolute; left:5px; top:40%; width:auto; padding:5px 10px;">&lt;</button>
        <button onclick="nextSlide()" style="position:absolute; right:5px; top:40%; width:auto; padding:5px 10px;">&gt;</button>
    </div>
</div>

<!-- 2. ИСТОРИЯ ЗАЯВОК -->
<div class="container">
    <h3>Мои заявки (<?=htmlspecialchars($_SESSION['fio'])?>)</h3>
    <?php foreach($apps as $a): ?>
        <div style="border-bottom:1px solid #eee; padding:10px 0;">
            <p><b>Курс:</b> <?=$a['title']?></p>
            <p><b>Дата старта:</b> <?=date('d.m.Y', strtotime($a['start_date']))?></p>
            <p><b>Статус:</b> <span style="color:blue;"><?=$a['status']?></span></p>
            
            <!-- Отзыв доступен ТОЛЬКО при статусе "Обучение завершено" -->
            <?php if ($a['status'] === 'Обучение завершено'): ?>
                <?php if ($a['review']): ?>
                    <p><i>Ваш отзыв: <?=htmlspecialchars($a['review'])?></i></p>
                <?php else: ?>
                    <form method="POST" style="box-shadow:none; padding:0; margin:0; width:100%;">
                        <input type="hidden" name="app_id" value="<?=$a['id']?>">
                        <textarea name="review" placeholder="Оставьте отзыв..." required></textarea>
                        <button>Отправить отзыв</button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<!-- JS-КОД СЛАЙДЕРА (Автопереключение 3 сек + Кнопки ручного управления) -->
<script>
    const images = ['img1.jpg', 'img2.jpg', 'img3.jpg', 'img4.jpg']; // Слайды должны лежать в папке
    let index = 0;
    const slide = document.getElementById('slide');

    function showSlide(i) {
        index = (i + images.length) % images.length; // Циклический обход
        slide.src = images[index];
    }
    function nextSlide() { showSlide(index + 1); }
    function prevSlide() { showSlide(index - 1); }

    // Автоматическое переключение каждые 3 секунды
    setInterval(nextSlide, 3000);
</script>
