<?php
	namespace Project\Controllers;
	use \Core\Controller;
	use \Project\Models\Product as ProductModel;

	class ProductController extends Controller
	{
		private $products = [
			1 => ['name' => 'product1', 'price' => 100, 'quantity' => 5, 'category' => 'category1'],
			2 => ['name' => 'product2', 'price' => 200, 'quantity' => 6, 'category' => 'category2'],
			3 => ['name' => 'product3', 'price' => 300, 'quantity' => 7, 'category' => 'category2'],
			4 => ['name' => 'product4', 'price' => 400, 'quantity' => 8, 'category' => 'category3'],
			5 => ['name' => 'product5', 'price' => 500, 'quantity' => 9, 'category' => 'category3'],
		];

		public function show($params)
		{
			$n = (int)($params['n'] ?? 0);

			if (!isset($this->products[$n])) {
				$this->title = 'Продукт не найден';
				return $this->render('product/notFound', ['id' => $n]);
			}

			$product = $this->products[$n];
			$this->title = 'Продукт "' . $product['name'] . '"';

			return $this->render('product/show', [
				'n'       => $n,
				'product' => $product,
			]);
		}

		public function all()
		{
			$this->title = 'Список всех продуктов (массив)';

			return $this->render('product/all', ['products' => $this->products]);
		}

		public function oneDb($params)
		{
			$id = (int)($params['id'] ?? 0);
			$product = (new ProductModel)->getById($id);

			if (!$product) {
				$this->title = 'Продукт не найден';
				return $this->render('product/notFound', ['id' => $id]);
			}

			$this->title = $product['name'];

			return $this->render('product/dbOne', ['product' => $product]);
		}

		public function allDb()
		{
			$this->title = 'Продукты из базы данных';

			return $this->render('product/dbAll', ['products' => (new ProductModel)->getAll()]);
		}
	}