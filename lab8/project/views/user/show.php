<h1>Пользователь <?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></h1>
<table>
	<tr><th>id</th><td><?= htmlspecialchars((string)$id, ENT_QUOTES, 'UTF-8') ?></td></tr>
	<tr><th>name</th><td><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></td></tr>
	<tr><th>age</th><td><?= htmlspecialchars($user['age'], ENT_QUOTES, 'UTF-8') ?></td></tr>
	<tr><th>salary</th><td><?= htmlspecialchars((string)$user['salary'], ENT_QUOTES, 'UTF-8') ?></td></tr>
</table>