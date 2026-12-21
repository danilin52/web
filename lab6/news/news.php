<?php
declare(strict_types=1);

date_default_timezone_set('Europe/Moscow');

require_once __DIR__ . '/NewsDB.class.php';

$news = null;
$errMsg = '';
$form = [
    'title'       => '',
    'category'    => '',
    'description' => '',
    'source'      => '',
];

try {
    $news = new NewsDB();

    if (isset($_GET['del_id'])) {
        require __DIR__ . '/delete_news.inc.php';
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require __DIR__ . '/save_news.inc.php';
    }
} catch (RuntimeException $e) {
    $errMsg = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Новостная лента</title>
    <link rel="stylesheet" href="css/news.css">
</head>
<body>
<header class="page-header">
    <div class="container">
        <h1>Последние новости</h1>
        <nav class="page-nav">
            <a href="../">Лабораторная работа №6</a>
            <a href="../../">Все лабораторные</a>
            <a href="rss.xml" type="application/rss+xml">RSS-лента</a>
        </nav>
    </div>
</header>

<main class="container">
    <?php if ($errMsg !== ''): ?>
        <div class="error"><?= htmlspecialchars($errMsg, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($news !== null): ?>
    <section class="form-card">
        <h2>Добавить новость</h2>
        <form action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" method="post">
            <div class="form-grid">
                <label class="field field-wide">
                    <span>Заголовок новости</span>
                    <input type="text" name="title" value="<?= htmlspecialchars($form['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" placeholder="Например: Открытие новой выставки">
                </label>

                <label class="field">
                    <span>Категория</span>
                    <select name="category">
                        <option value="">-- Выберите --</option>
                        <?php foreach ($news as $categoryId => $categoryName): ?>
                            <option value="<?= (int)$categoryId ?>"<?= $form['category'] === (string)$categoryId ? ' selected' : '' ?>><?= htmlspecialchars((string)$categoryName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label class="field field-wide">
                    <span>Текст новости</span>
                    <textarea name="description" cols="50" rows="5" placeholder="О чём новость?"><?= htmlspecialchars($form['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></textarea>
                </label>

                <label class="field field-wide">
                    <span>Источник</span>
                    <input type="text" name="source" value="<?= htmlspecialchars($form['source'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" placeholder="Например: Пресс-служба">
                </label>
            </div>

            <button type="submit" class="btn">Добавить!</button>
        </form>
    </section>

    <section class="news-list">
        <?php require __DIR__ . '/get_news.inc.php'; ?>
    </section>

    <details class="diagram-card">
        <summary>Диаграмма классов приложения</summary>
        <img src="diagrams/news.svg" alt="Диаграмма классов новостного приложения">
    </details>
    <?php endif; ?>
</main>

<footer class="page-footer">
    <div class="container">
        Лабораторная работа №6 — PDO и транзакции
    </div>
</footer>
</body>
</html>