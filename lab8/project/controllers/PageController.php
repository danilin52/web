<?php
	namespace Project\Controllers;
	use \Core\Controller;
	use \Project\Models\Page as PageModel;
	use \Project\Models\Pages as PagesModel;

	class PageController extends Controller
	{
		private $pages = [
			1 => ['title' => 'страница 1', 'text' => 'текст страницы 1'],
			2 => ['title' => 'страница 2', 'text' => 'текст страницы 2'],
			3 => ['title' => 'страница 3', 'text' => 'текст страницы 3'],
		];

		public function show($params)
		{
			$id = (int)($params['id'] ?? 0);

			if (!isset($this->pages[$id])) {
				$this->title = 'Страница не найдена';
				return $this->render('error/notFound');
			}

			$page = $this->pages[$id];
			$this->title = $page['title'];

			return $this->render('page/arrayShow', [
				'title' => $page['title'],
				'text'  => $page['text'],
			]);
		}

		public function test()
		{
			$model = new PageModel;

			$this->title = 'Тест модели Page';

			return $this->render('page/test', [
				'one3'  => $model->getById(3),
				'one5'  => $model->getById(5),
				'range' => $model->getByRange(2, 5),
			]);
		}

		public function one($params)
		{
			$id = (int)($params['id'] ?? 0);
			$page = (new PagesModel)->getById($id);

			if (!$page) {
				$this->title = 'Страница не найдена';
				return $this->render('error/notFound');
			}

			$this->title = $page['title'];

			return $this->render('page/one', [
				'h1'   => $page['title'],
				'text' => $page['text'],
			]);
		}

		public function all()
		{
			$this->title = 'Список всех страниц';

			return $this->render('page/all', [
				'h1'    => $this->title,
				'pages' => (new PagesModel)->getAll(),
			]);
		}
	}