-- Лабораторная работа №8. Схема БД и тестовые данные.
-- Импортируется автоматически через setup.php или вручную в phpMyAdmin.

CREATE TABLE IF NOT EXISTS page (
	id INT NOT NULL AUTO_INCREMENT,
	title VARCHAR(255) NOT NULL,
	text TEXT NOT NULL,
	PRIMARY KEY (id)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO page (id, title, text) VALUES
	(1, 'Страница 1', 'Текст первой страницы'),
	(2, 'Страница 2', 'Текст второй страницы'),
	(3, 'Страница 3', 'Текст третьей страницы'),
	(4, 'Страница 4', 'Текст четвёртой страницы'),
	(5, 'Страница 5', 'Текст пятой страницы');

CREATE TABLE IF NOT EXISTS pages (
	id INT NOT NULL AUTO_INCREMENT,
	title VARCHAR(255) NOT NULL,
	text TEXT NOT NULL,
	PRIMARY KEY (id)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO pages (id, title, text) VALUES
	(1, 'Первая статья', 'Содержимое первой статьи. Это текст из базы данных.'),
	(2, 'Вторая статья', 'Содержимое второй статьи. Тоже читается из таблицы pages.'),
	(3, 'Третья статья', 'Содержимое третьей статьи. Проверяем роутинг /page/:id.'),
	(4, 'Четвёртая статья', 'Содержимое четвёртой статьи.'),
	(5, 'Пятая статья', 'Содержимое пятой статьи.');

CREATE TABLE IF NOT EXISTS products (
	id INT NOT NULL AUTO_INCREMENT,
	name VARCHAR(255) NOT NULL,
	price INT NOT NULL,
	quantity INT NOT NULL,
	description TEXT NOT NULL,
	PRIMARY KEY (id)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO products (id, name, price, quantity, description) VALUES
	(1, 'product1', 100, 5, 'Первый продукт из базы данных'),
	(2, 'product2', 200, 6, 'Второй продукт из базы данных'),
	(3, 'product3', 300, 7, 'Третий продукт из базы данных'),
	(4, 'product4', 400, 8, 'Четвёртый продукт из базы данных'),
	(5, 'product5', 500, 9, 'Пятый продукт из базы данных');