<?php
	namespace Project\Models;
	use \Core\Model;

	// Модель для таблицы pages (пункт 7 лабораторной).
	class Pages extends Model
	{
		public function getById($id)
		{
			$id = (int)$id;
			return $this->findOne("SELECT * FROM pages WHERE id=$id");
		}

		public function getAll()
		{
			return $this->findMany("SELECT id, title FROM pages");
		}
	}
