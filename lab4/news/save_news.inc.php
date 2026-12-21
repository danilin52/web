<?php
declare(strict_types=1);

/**
 * Обработчик формы добавления новости.
 *
 * @var NewsDB $news
 * @var string $errMsg
 */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    return;
}

$form = [
    'title'       => (string)($_POST['title'] ?? ''),
    'category'    => (string)($_POST['category'] ?? ''),
    'description' => (string)($_POST['description'] ?? ''),
    'source'      => (string)($_POST['source'] ?? ''),
];

$title       = trim(strip_tags((string)($_POST['title'] ?? '')));
$description = trim(strip_tags((string)($_POST['description'] ?? '')));
$source      = trim(strip_tags((string)($_POST['source'] ?? '')));
$category    = filter_var($_POST['category'] ?? null, FILTER_VALIDATE_INT);

$categoryIsValid = is_int($category) && in_array($category, [1, 2, 3], true);

if ($title === '' || $description === '' || $source === '' || !$categoryIsValid) {
    $errMsg = 'Заполните все поля формы!';
} elseif ($news->saveNews($title, $category, $description, $source)) {
    // Успех: перезапрос страницы, чтобы избавиться от повторной отправки формы
    header('Location: news.php', true, 303);
    exit;
} else {
    $errMsg = 'Произошла ошибка при добавлении новости';
}
