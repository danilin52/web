<h1>Продукты из базы данных</h1>
<table>
	<tr><th>id</th><th>Название</th><th>Цена</th><th>Количество</th><th>Стоимость</th><th>Описание</th><th></th></tr>
	<?php foreach ($products as $product): ?>
	<tr>
		<td><?= htmlspecialchars((string)$product['id'], ENT_QUOTES, 'UTF-8') ?></td>
		<td><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></td>
		<td><?= htmlspecialchars((string)$product['price'], ENT_QUOTES, 'UTF-8') ?>$</td>
		<td><?= htmlspecialchars((string)$product['quantity'], ENT_QUOTES, 'UTF-8') ?></td>
		<td><?= htmlspecialchars((string)($product['price'] * $product['quantity']), ENT_QUOTES, 'UTF-8') ?>$</td>
		<td><?= htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8') ?></td>
		<td><a href="/lab8/db-product/<?= (int)$product['id'] ?>/">открыть</a></td>
	</tr>
	<?php endforeach; ?>
</table>