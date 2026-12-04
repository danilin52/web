<?php
	namespace Project\Models;
	use \Core\Model;

	class Page extends Model
	{
		// 6.2 — таблица page
		public function getPageById($id)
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

		// 7.3 — таблица pages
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