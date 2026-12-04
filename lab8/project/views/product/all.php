<h1>Список всех продуктов</h1>
<table>
	<tr><th>№</th><th>Название</th><th>Цена</th><th>Количество</th><th>Категория</th></tr>
	<?php foreach ($products as $n => $product): ?>
	<tr>
		<td><?= htmlspecialchars((string)$n, ENT_QUOTES, 'UTF-8') ?></td>
		<td><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></td>
		<td><?= htmlspecialchars((string)$product['price'], ENT_QUOTES, 'UTF-8') ?>$</td>
		<td><?= htmlspecialchars((string)$product['quantity'], ENT_QUOTES, 'UTF-8') ?></td>
		<td><?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?></td>
	</tr>
	<?php endforeach; ?>
</table>