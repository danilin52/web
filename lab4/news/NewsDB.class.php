<?php
declare(strict_types=1);

require_once __DIR__ . '/INewsDB.class.php';

/**
 * Класс NewsDB
 * Реализует интерфейс INewsDB и работает с новостной лентой
 * на основе базы данных SQLite.
 */
class NewsDB implements INewsDB, IteratorAggregate
{
    /** Имя файла базы данных (создаётся в каталоге проекта) */
    const DB_NAME = 'news.db';

    /** @var SQLite3 Экземпляр базы данных */
    private SQLite3 $_db;

    /** @var array Справочник категорий: id => название */
    private array $items = [];

    /**
     * Подключается к базе данных. Если базы ещё нет, создаёт её
     * и заполняет таблицу категорий.
     */
    public function __construct()
    {
        $path = __DIR__ . '/' . self::DB_NAME;
        $isNew = !file_exists($path);

        $this->_db = new SQLite3($path);
        $this->_db->busyTimeout(5000);

        if ($isNew || !$this->schemaExists()) {
            $this->createSchema();
        }

        $this->getCategories();
    }

    /**
     * Закрывает соединение с базой данных.
     */
    public function __destruct()
    {
        if (isset($this->_db)) {
            $this->_db->close();
            unset($this->_db);
        }
    }

    /**
     * Доступ к соединению с БД для классов-наследников.
     */
    protected function getDb(): SQLite3
    {
        return $this->_db;
    }

    /**
     * Возвращает итератор по справочнику категорий.
     * Благодаря IteratorAggregate объект $news можно перебирать
     * в цикле foreach: id категории => название.
     */
    public function getIterator(): ArrayIterator
    {
        return new ArrayIterator($this->items);
    }

    /**
     * Загружает справочник категорий в свойство items.
     * Ключи массива — id категорий, значения — их названия.
     */
    private function getCategories(): void
    {
        $result = $this->_db->query('SELECT id, name FROM category ORDER BY id');

        if ($result === false) {
            return;
        }

        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $this->items[(int)$row['id']] = (string)$row['name'];
        }

        $result->finalize();
    }

    /**
     * Добавление новой записи в новостную ленту.
     *
     * @return boolean Результат успех/ошибка
     */
    public function saveNews($title, $category, $description, $source): bool
    {
        $dt = time();

        $stmt = $this->_db->prepare(
            'INSERT INTO msgs (title, category, description, source, datetime)
             VALUES (:title, :category, :description, :source, :datetime)'
        );

        if ($stmt === false) {
            return false;
        }

        $stmt->bindValue(':title', (string)$title, SQLITE3_TEXT);
        $stmt->bindValue(':category', (int)$category, SQLITE3_INTEGER);
        $stmt->bindValue(':description', (string)$description, SQLITE3_TEXT);
        $stmt->bindValue(':source', (string)$source, SQLITE3_TEXT);
        $stmt->bindValue(':datetime', $dt, SQLITE3_INTEGER);

        $result = $stmt->execute();
        $stmt->close();

        return $result !== false;
    }

    /**
     * Выборка всех записей из новостной ленты в обратном порядке.
     *
     * @return array|false Массив новостей или false при ошибке
     */
    public function getNews(): array|false
    {
        $sql = 'SELECT msgs.id AS id, title, category.name AS category,
                       description, source, datetime
                FROM msgs, category
                WHERE category.id = msgs.category
                ORDER BY msgs.id DESC';

        $result = $this->_db->query($sql);

        if ($result === false) {
            return false;
        }

        $items = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $items[] = $row;
        }
        $result->finalize();

        return $items;
    }

    /**
     * Удаление записи из новостной ленты.
     *
     * Возвращает false и в случае, когда запись с таким id не найдена:
     * так пользователь увидит сообщение об ошибке, а не пустую страницу.
     *
     * @return boolean Результат успех/ошибка
     */
    public function deleteNews($id): bool
    {
        $stmt = $this->_db->prepare('DELETE FROM msgs WHERE id = :id');

        if ($stmt === false) {
            return false;
        }

        $stmt->bindValue(':id', (int)$id, SQLITE3_INTEGER);
        $result = $stmt->execute();
        $stmt->close();

        if ($result === false) {
            return false;
        }

        return $this->_db->changes() > 0;
    }

    /**
     * Проверяет, созданы ли таблицы приложения.
     */
    private function schemaExists(): bool
    {
        $count = $this->_db->querySingle(
            "SELECT COUNT(*) FROM sqlite_master
             WHERE type = 'table' AND name IN ('msgs', 'category')"
        );

        return (int)$count === 2;
    }

    /**
     * Создаёт таблицы msgs и category и заполняет справочник категорий.
     */
    private function createSchema(): void
    {
        $sql = 'CREATE TABLE IF NOT EXISTS msgs(
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    title TEXT,
                    category INTEGER,
                    description TEXT,
                    source TEXT,
                    datetime INTEGER
                )';

        if (!$this->_db->exec($sql)) {
            throw new RuntimeException(
                'Не удалось создать таблицу msgs: ' . $this->_db->lastErrorMsg()
            );
        }

        $sql = 'CREATE TABLE IF NOT EXISTS category(
                    id INTEGER,
                    name TEXT
                )';

        if (!$this->_db->exec($sql)) {
            throw new RuntimeException(
                'Не удалось создать таблицу category: ' . $this->_db->lastErrorMsg()
            );
        }

        $count = (int)$this->_db->querySingle('SELECT COUNT(*) FROM category');

        if ($count === 0) {
            $sql = "INSERT INTO category (id, name)
                    SELECT 1 AS id, 'Политика' AS name
                    UNION SELECT 2 AS id, 'Культура' AS name
                    UNION SELECT 3 AS id, 'Спорт' AS name";

            if (!$this->_db->exec($sql)) {
                throw new RuntimeException(
                    'Не удалось заполнить таблицу category: ' . $this->_db->lastErrorMsg()
                );
            }
        }
    }
}
