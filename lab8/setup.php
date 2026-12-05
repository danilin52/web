<?php
/**
 * Одноразовый скрипт создания таблиц и тестовых данных.
 * Открыть в браузере: /lab8/setup.php?key=lab8-setup-2026
 * После успешного выполнения файл можно удалить.
 */

declare(strict_types=1);

if (($_GET['key'] ?? '') !== 'lab8-setup-2026') {
	http_response_code(403);
	exit('Forbidden');
}

require __DIR__ . '/project/config/connection.php';

header('Content-Type: text/plain; charset=UTF-8');

$link = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$link) {
	exit('Ошибка подключения к БД: ' . mysqli_connect_error() . PHP_EOL .
		'Проверьте project/config/connection.php и наличие базы данных ' . DB_NAME . PHP_EOL);
}

mysqli_set_charset($link, 'utf8mb4');

$sql = file_get_contents(__DIR__ . '/schema.sql');

// Убираем строки-комментарии, чтобы они не приклеивались к первому запросу.
$sql = preg_replace('/^\s*--.*$/m', '', $sql);

$statements = array_filter(array_map('trim', explode(';', $sql)));

foreach ($statements as $statement) {
	if ($statement === '') {
		continue;
	}

	if (!mysqli_query($link, $statement)) {
		echo 'Ошибка: ' . mysqli_error($link) . PHP_EOL . 'Запрос: ' . $statement . PHP_EOL;
		exit;
	}
}

echo 'Готово. Таблицы page, pages, products созданы и заполнены.' . PHP_EOL;
echo 'Теперь можно открыть /lab8/pages/ и /lab8/db-products/' . PHP_EOL;