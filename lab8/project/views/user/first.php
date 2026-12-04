<h1>Первые <?= htmlspecialchars((string)$n, ENT_QUOTES, 'UTF-8') ?> пользователей</h1>
<table>
	<tr><th>id</th><th>name</th><th>age</th><th>salary</th></tr>
	<?php foreach ($users as $id => $user): ?>
	<tr>
		<td><?= htmlspecialchars((string)$id, ENT_QUOTES, 'UTF-8') ?></td>
		<td><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></td>
		<td><?= htmlspecialchars($user['age'], ENT_QUOTES, 'UTF-8') ?></td>
		<td><?= htmlspecialchars((string)$user['salary'], ENT_QUOTES, 'UTF-8') ?></td>
	</tr>
	<?php endforeach; ?>
</table>