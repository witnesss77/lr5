<?php
require_once __DIR__ . '/db.php';

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

try {
    $result = $mysql->query('SELECT id, name, definition, image FROM terms ORDER BY id');
    $terms = $result->fetch_all(MYSQLI_ASSOC);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('Таблица terms не найдена. Импортируйте lab5_data.sql через phpMyAdmin.');
}

// Готовые иллюстрации можно выбирать и для новых записей.
$pictures = [
    'php.svg' => 'PHP',
    'mysql.svg' => 'MySQL',
    'database.svg' => 'База данных',
    'dbms.svg' => 'СУБД',
    'table.svg' => 'Таблица',
    'record.svg' => 'Запись',
    'field.svg' => 'Поле',
    'sql.svg' => 'SQL',
    'primary-key.svg' => 'Первичный ключ',
    'foreign-key.svg' => 'Внешний ключ',
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторная работа № 5 — PHP и MySQL</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
<header class="site-header">
    <h1>Лабораторная работа № 5</h1>
    <p>Подключение к базе данных с помощью PHP</p>
</header>
<main class="container">
    <h2>Словарь терминов</h2>
    <p class="intro">Термины и изображения загружаются из базы данных MySQL с помощью PHP.</p>

    <div class="table-wrap">
        <table class="terms-table">
            <thead>
                <tr><th>№</th><th>Термин</th><th>Определение</th></tr>
            </thead>
            <tbody>
                <?php foreach ($terms as $number => $term): ?>
                    <tr>
                        <td><?= $number + 1 ?></td>
                        <td class="term-name"><?= e($term['name']) ?></td>
                        <td><?= e($term['definition']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <h2 class="section-title">Изображения терминов</h2>
    <p class="intro">Наведите курсор на картинку, чтобы увидеть её название.</p>
    <div class="image-gallery">
        <?php foreach ($terms as $term): ?>
            <div class="image-card">
                <img src="img/<?= e(basename($term['image'])) ?>"
                     alt="Иллюстрация: <?= e($term['name']) ?>"
                     title="<?= e($term['name']) ?>"
                     loading="lazy">
                <span><?= e($term['name']) ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <section class="form-section" id="add">
        <h2>Добавить новый термин</h2>
        <p class="intro">Введите термин, определение и выберите для него изображение.</p>
        <form method="post" action="add.php">
            <div class="form-row">
                <label for="name">Термин</label>
                <input class="control" type="text" name="name" id="name" maxlength="150" required placeholder="Например, Индекс">
            </div>
            <div class="form-row">
                <label for="definition">Определение</label>
                <textarea class="control" name="definition" id="definition" rows="4" required placeholder="Введите определение термина"></textarea>
            </div>
            <div class="form-row">
                <label for="image">Изображение</label>
                <select class="control" name="image" id="image" required>
                    <?php foreach ($pictures as $file => $label): ?>
                        <option value="<?= e($file) ?>"><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-actions"><button class="btn" type="submit">Добавить в базу данных</button></div>
        </form>
    </section>
</main>
<footer class="site-footer">Лабораторная работа № 5 · PHP + MySQL</footer>
</body>
</html>
