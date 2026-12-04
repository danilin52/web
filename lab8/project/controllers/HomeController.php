<?php
	namespace Project\Controllers;
	use \Core\Controller;

	class HomeController extends Controller
	{
		public function index()
		{
			$this->title = 'Лабораторная работа №8 — MVC';

			return $this->render('home/index');
		}
	}