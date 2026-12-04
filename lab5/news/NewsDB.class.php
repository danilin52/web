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

    /** Имя файла RSS-ленты */
    const RSS_NAME = 'rss.xml';

    /** Заголовок RSS-ленты */
    const RSS_TITLE = 'Последние новости';

    /** Абсолютный адрес новостной ленты */
    const RSS_LINK = 'http://pipapipkin.temp.swtest.ru/lab5/news/news.php';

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

        if ($result === false) {
            return false;
        }

        // После добавления новости обновляем RSS-ленту
        $this->createRss();

        return true;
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

        if ($this->_db->changes() === 0) {
            return false;
        }

        // В RSS-ленте не должно оставаться удалённой новости
        $this->createRss();

        return true;
    }

    /**
     * Формирует RSS-документ на основе новостной ленты и сохраняет
     * его в файл RSS_NAME в каталоге проекта.
     *
     * @return boolean Результат сохранения файла
     */
    public function createRss(): bool
    {
        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;
        $dom->preserveWhiteSpace = false;

        // Подключаем XSLT-оформление: RSS-ридеры его игнорируют,
        // а браузеры показывают ленту в удобном для чтения виде.
        $stylesheet = $dom->createProcessingInstruction(
            'xml-stylesheet',
            'type="text/xsl" href="rss.xsl"'
        );
        $dom->appendChild($stylesheet);

        // Корневой элемент rss с атрибутом version="2.0"
        $rss = $dom->createElement('rss');
        $rss = $dom->appendChild($rss);

        $version = $dom->createAttribute('version');
        $version->value = '2.0';
        $rss->appendChild($version);

        // Канал и его основные элементы
        $channel = $dom->createElement('channel');
        $channel = $rss->appendChild($channel);

        $title = $dom->createElement('title');
        $title->appendChild($dom->createTextNode(self::RSS_TITLE));
        $channel->appendChild($title);

        $link = $dom->createElement('link');
        $link->appendChild($dom->createTextNode(self::RSS_LINK));
        $channel->appendChild($link);

        // Обязательный элемент channel для валидного RSS 2.0
        $channelDescription = $dom->createElement('description');
        $channelDescription->appendChild(
            $dom->createTextNode('Новостная лента учебного приложения')
        );
        $channel->appendChild($channelDescription);

        $newsItems = $this->getNews();

        if ($newsItems !== false) {
            foreach ($newsItems as $news) {
                $item = $dom->createElement('item');

                $itemTitle = $dom->createElement('title');
                $itemTitle->appendChild($dom->createTextNode((string)$news['title']));
                $item->appendChild($itemTitle);

                $itemLink = $dom->createElement('link');
                $itemLink->appendChild(
                    $dom->createTextNode(self::RSS_LINK . '?id=' . (int)$news['id'])
                );
                $item->appendChild($itemLink);

                $itemGuid = $dom->createElement('guid');
                $itemGuid->appendChild(
                    $dom->createTextNode(self::RSS_LINK . '?id=' . (int)$news['id'])
                );
                $itemGuid->setAttribute('isPermaLink', 'true');
                $item->appendChild($itemGuid);

                // Текст новости оборачиваем в CDATA.
                // Если в тексте встречается ]]> , разбиваем его на несколько
                // CDATA-секций, чтобы документ оставался корректным XML.
                $itemDescription = $dom->createElement('description');
                $description = (string)$news['description'];
                $parts = explode(']]>', $description);
                $last = count($parts) - 1;

                foreach ($parts as $index => $part) {
                    if ($index > 0) {
                        $part = '>' . $part;
                    }
                    if ($index < $last) {
                        $part .= ']]';
                    }
                    $itemDescription->appendChild($dom->createCDATASection($part));
                }

                $item->appendChild($itemDescription);

                $itemPubDate = $dom->createElement('pubDate');
                $itemPubDate->appendChild(
                    $dom->createTextNode(date(DATE_RSS, (int)$news['datetime']))
                );
                $item->appendChild($itemPubDate);

                $itemCategory = $dom->createElement('category');
                $itemCategory->appendChild($dom->createTextNode((string)$news['category']));
                $item->appendChild($itemCategory);

                $channel->appendChild($item);
            }
        }

        return $dom->save(__DIR__ . '/' . self::RSS_NAME) !== false;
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
