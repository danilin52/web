<?php
declare(strict_types=1);

if (($_GET['key'] ?? '') !== 'lab8-dbprobe-2026-12-05') {
	http_response_code(403);
	exit('Forbidden');
}

header('Content-Type: text/plain; charset=UTF-8');

require __DIR__ . '/../config/connection.php';

$link = @mysqli_connect(DB_HOST, DB_USER, DB_PASS);

if (!$link) {
	exit('CONNECT FAIL: ' . mysqli_connect_error() . PHP_EOL);
}

echo 'CONNECT OK' . PHP_EOL;
echo 'DB_USER=' . DB_USER . ' DB_NAME=' . DB_NAME . PHP_EOL;

$res = mysqli_query($link, 'SELECT USER(), CURRENT_USER(), DATABASE()');
if ($res) {
	$row = mysqli_fetch_row($res);
	echo 'USER=' . $row[0] . ' CURRENT_USER=' . $row[1] . ' DATABASE=' . ($row[2] ?? 'NULL') . PHP_EOL;
}

$res = mysqli_query($link, 'SHOW DATABASES');
if ($res) {
	echo 'DATABASES:' . PHP_EOL;
	while ($row = mysqli_fetch_row($res)) {
		echo ' - ' . $row[0] . PHP_EOL;
	}
} else {
	echo 'SHOW DATABASES FAIL: ' . mysqli_error($link) . PHP_EOL;
}

$res = mysqli_query($link, 'SHOW GRANTS FOR CURRENT_USER()');
if ($res) {
	echo 'GRANTS:' . PHP_EOL;
	while ($row = mysqli_fetch_row($res)) {
		echo ' - ' . $row[0] . PHP_EOL;
	}
} else {
	echo 'SHOW GRANTS FAIL: ' . mysqli_error($link) . PHP_EOL;
}

$candidates = [DB_NAME, 'pipapipkin', 'pipapipkin_mvc', 'pipapipkin_lab8', 'pipapipkin_mvc_lab8'];
foreach (array_unique($candidates) as $db) {
	$sel = @mysqli_select_db($link, $db);
	echo 'DB ' . $db . ': ' . ($sel ? 'OK' : 'FAIL (' . mysqli_errno($link) . ') ' . mysqli_error($link)) . PHP_EOL;

	if ($sel) {
		$r = mysqli_query($link, 'SHOW TABLES');
		if ($r) {
			$tables = [];
			while ($row = mysqli_fetch_row($r)) {
				$tables[] = $row[0];
			}
			echo '  TABLES=' . implode(',', $tables) . PHP_EOL;
		}
	}
}
