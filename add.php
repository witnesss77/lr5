<?php
// Страница принимает POST-запрос, добавляет новую запись и показывает результат.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/db.php';

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$name = trim($_POST['name'] ?? '');
$definition = trim($_POST['definition'] ?? '');
$image = $_POST['image'] ?? '';

$allowedImages = [
    'php.svg', 'mysql.svg', 'database.svg', 'dbms.svg', 'table.svg',
    'record.svg', 'field.svg', 'sql.svg', 'primary-key.svg', 'foreign-key.svg'
];
$success = false;
$message = '';

if ($name === '' || $definition === '' || !in_array($image, $allowedImages, true)) {
    $message = 'Заполните все поля формы и выберите изображение.';
} elseif (strlen($name) > 150 * 4 || strlen($definition) > 10000) {
    $message = 'Слишком длинный текст. Сократите термин или определение.';
} else {
    try {
        $statement = $mysql->prepare('INSERT INTO terms (name, definition, image) VALUES (?, ?, ?)');
        $statement->bind_param('sss', $name, $definition, $image);
        $statement->execute();
        $statement->close();
        $success = true;
        $message = 'Новый термин успешно добавлен в базу данных!';
    } catch (mysqli_sql_exception $e) {
        $message = $e->getCode() === 1062
            ? 'Такой термин уже есть в базе данных.'
            : 'Не удалось сохранить термин. Проверьте подключение к базе данных.';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результат добавления — Лабораторная работа № 5</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
<header class="site-header">
    <h1>Лабораторная работа № 5</h1>
    <p>Добавление данных в MySQL</p>
</header>
<main class="container result-container">
    <h2>Результат сохранения</h2>
    <p class="result-message <?= $success ? 'success' : 'error' ?>"><?= e($message) ?></p>
    <?php if ($success): ?>
        <p><strong>Добавленный термин:</strong> <?= e($name) ?></p>
        <p><strong>Определение:</strong> <?= e($definition) ?></p>
    <?php endif; ?>
    <a class="btn" href="index.php">Вернуться на главную</a>
</main>
<footer class="site-footer">Лабораторная работа № 5 · PHP + MySQL</footer>
</body>
</html>
