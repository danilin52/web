<?php
declare(strict_types=1);

if (($_GET['key'] ?? '') !== 'lab8-probe-2026-12-05') {
	http_response_code(403);
	exit('Forbidden');
}

header('Content-Type: text/plain; charset=UTF-8');

$users = ['pipapipkin_mvc', 'pipapipkin'];
$passes = ['lab8pass', '1@6y71CJBC8SMmAY', '', 'pipapipkin', 'pipapipkin_mvc'];
$dbs = ['pipapipkin_mvc', 'pipapipkin'];

foreach ($users as $u) {
	foreach ($passes as $p) {
		$link = @mysqli_connect('localhost', $u, $p);
		if (!$link) {
			echo "FAIL user=$u pass=[" . ($p === '' ? 'empty' : 'set') . "] " . mysqli_connect_error() . "\n";
			continue;
		}
		echo "CONNECT OK user=$u pass=[" . ($p === '' ? 'empty' : 'set') . "]\n";
		foreach ($dbs as $db) {
			$sel = @mysqli_select_db($link, $db);
			echo "  db=$db select=" . ($sel ? 'OK' : 'FAIL') . "\n";
			if ($sel) {
				$res = @mysqli_query($link, 'SHOW TABLES');
				if ($res) {
					$tables = [];
					while ($row = mysqli_fetch_row($res)) {
						$tables[] = $row[0];
					}
					echo "  tables=" . implode(',', $tables) . "\n";
				}
			}
		}
		mysqli_close($link);
	}
}
