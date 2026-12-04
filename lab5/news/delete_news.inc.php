<?php
declare(strict_types=1);

/**
 * Обработчик удаления новости.
 *
 * @var NewsDB $news
 * @var string $errMsg
 */

if (!isset($_GET['del_id'])) {
    return;
}

$id = filter_var(
    $_GET['del_id'],
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if ($id === false) {
    // Передана произвольная строка или неположительное число
    $errMsg = 'Некорректный идентификатор новости';
} elseif ($news->deleteNews($id)) {
    // Успех: перезапрос страницы, чтобы убрать id из адресной строки
    header('Location: news.php', true, 303);
    exit;
} else {
    // В том числе случай, когда записи с таким id уже нет
    $errMsg = 'Произошла ошибка при удалении новости';
}
