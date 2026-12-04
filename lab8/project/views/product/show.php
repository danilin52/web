<h1>Продукт "<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>" из категории "<?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?>"</h1>
<p>
	Цена: <?= htmlspecialchars((string)$product['price'], ENT_QUOTES, 'UTF-8') ?>$, количество: <?= htmlspecialchars((string)$product['quantity'], ENT_QUOTES, 'UTF-8') ?>
</p>
<p>
	Стоимость (цена * количество): <?= htmlspecialchars((string)($product['price'] * $product['quantity']), ENT_QUOTES, 'UTF-8') ?>$
</p>
<p class="msg">
	Номер продукта в массиве: <?= htmlspecialchars((string)$n, ENT_QUOTES, 'UTF-8') ?>
</p>