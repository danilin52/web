<h1><?= htmlspecialchars($h1, ENT_QUOTES, 'UTF-8') ?></h1>
<div id="content">
	<table>
		<tr>
			<th>id</th>
			<th>title</th>
			<th>ссылка</th>
		</tr>
		<?php foreach ($pages as $page): ?>
		<tr>
			<td><?= htmlspecialchars((string)$page['id'], ENT_QUOTES, 'UTF-8') ?></td>
			<td><?= htmlspecialchars($page['title'], ENT_QUOTES, 'UTF-8') ?></td>
			<td><a href="/lab8/page/<?= (int)$page['id'] ?>/">ссылка на страницу</a></td>
		</tr>
		<?php endforeach; ?>
	</table>
</div>