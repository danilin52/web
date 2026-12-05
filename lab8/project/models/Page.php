<?php
	namespace Project\Models;
	use \Core\Model;

	// Модель для таблицы page (пункт 6 лабораторной).
	class Page extends Model
	{
		public function getById($id)
		{
			$id = (int)$id;
			return $this->findOne("SELECT * FROM page WHERE id=$id");
		}

		public function getByRange($from, $to)
		{
			$from = (int)$from;
			$to   = (int)$to;
			return $this->findMany("SELECT * FROM page WHERE id>=$from AND id<=$to");
		}
	}
