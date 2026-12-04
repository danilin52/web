<?php
	use Core\Route;

	return [
		// Главная страница лабораторной работы
		new Route('/', 'home', 'index'),

		// 1. Проверка установки фреймворка
		new Route('/hello/', 'hello', 'index'),

		// 2.1 Контроллер Test и три действия
		new Route('/test/act1/', 'test', 'act1'),
		new Route('/test/act2/', 'test', 'act2'),
		new Route('/test/act3/', 'test', 'act3'),

		// 2.2 Сумма трёх чисел
		new Route('/nums/:n1/:n2/:n3', 'num', 'sum'),

		// 2.3–2.7 Пользователи (частные маршруты раньше общих)
		new Route('/user/all/', 'user', 'all'),
		new Route('/user/first/:n', 'user', 'first'),
		new Route('/user/:id/:key', 'user', 'info'),
		new Route('/user/:id', 'user', 'show'),

		// 3. Продукты из массива в контроллере
		new Route('/products/all/', 'product', 'all'),
		new Route('/product/:n', 'product', 'show'),

		// 4.3 Страницы из массива в контроллере
		new Route('/page-array/:id', 'page', 'show'),

		// 6.2 Тест модели Page (таблица page)
		new Route('/page-test/', 'page', 'test'),

		// 7. Статьи из базы данных (таблица pages)
		new Route('/pages/', 'page', 'all'),
		new Route('/page/:id', 'page', 'one'),

		// 7.8 Продукты из базы данных (таблица products)
		new Route('/db-products/', 'product', 'allDb'),
		new Route('/db-product/:id', 'product', 'oneDb'),
	];