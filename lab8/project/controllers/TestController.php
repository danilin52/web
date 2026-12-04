<?php
	namespace Project\Controllers;
	use \Core\Controller;

	class TestController extends Controller
	{
		public function act1()
		{
			$this->title = 'TestController :: act1';

			return $this->render('test/act', [
				'action' => 'act1',
				'text'   => 'Это результат действия <b>act1</b> контроллера TestController.',
			]);
		}

		public function act2()
		{
			$this->title = 'TestController :: act2';

			return $this->render('test/act', [
				'action' => 'act2',
				'text'   => 'Это результат действия <b>act2</b> контроллера TestController.',
			]);
		}

		public function act3()
		{
			$this->title = 'TestController :: act3';

			return $this->render('test/act', [
				'action' => 'act3',
				'text'   => 'Это результат действия <b>act3</b> контроллера TestController.',
			]);
		}
	}