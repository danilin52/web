<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="/lab8/project/webroot/styles.css">
	<title><?= htmlspecialchars($title !== '' ? $title : 'Лабораторная работа №8 — MVC', ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
	<header class="site-header">
		<div class="container header-inner">
			<img class="logo" src="/lab8/project/webroot/logo.svg" alt="Логотип лабораторной работы" width="120" height="40">
			<span class="header-title">хедер сайта</span>
			<nav class="top-nav">
				<a href="/lab8/">Главная</a>
				<a href="/lab8/hello/">hello</a>
				<a href="/lab8/test/act1/">test</a>
				<a href="/lab8/nums/1/2/3/">nums</a>
				<a href="/lab8/user/all/">users</a>
				<a href="/lab8/products/all/">products</a>
				<a href="/lab8/pages/">pages</a>
				<a href="/lab8/db-products/">products (БД)</a>
			</nav>
		</div>
	</header>
	<div class="container layout">
		<aside class="sidebar left">
			левый сайдбар
		</aside>
		<main>
			<?= $content ?>
		</main>
		<aside class="sidebar right">
			правый сайдбар
		</aside>
	</div>
	<footer class="site-footer">
		футер сайта
	</footer>
</body>
</html>