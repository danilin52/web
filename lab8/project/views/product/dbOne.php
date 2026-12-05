<h1><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h1>
<table>
	<tr><th>id</th><td><?= htmlspecialchars((string)$product['id'], ENT_QUOTES, 'UTF-8') ?></td></tr>
	<tr><th>Название</th><td><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></td></tr>
	<tr><th>Цена</th><td><?= htmlspecialchars((string)$product['price'], ENT_QUOTES, 'UTF-8') ?>$</td></tr>
	<tr><th>Количество</th><td><?= htmlspecialchars((string)$product['quantity'], ENT_QUOTES, 'UTF-8') ?></td></tr>
	<tr><th>Стоимость</th><td><?= htmlspecialchars((string)($product['price'] * $product['quantity']), ENT_QUOTES, 'UTF-8') ?>$</td></tr>
	<tr><th>Описание</th><td><?= htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8') ?></td></tr>
</table>
<p><a href="/lab8/db-products/">← Все продукты</a></p>