<?php
declare(strict_types=1);

require_once __DIR__ . '/INewsDB.class.php';

/**
 * Класс NewsDB (лабораторная работа №6)
 * Работа с новостной лентой через PDO + SQLite.
 */
class NewsDB implements INewsDB, IteratorAggregate
{
    const DB_NAME = 'news.db';
    const RSS_NAME = 'rss.xml';
    const RSS_TITLE = 'Последние новости';
    const RSS_LINK = 'http://pipapipkin.temp.swtest.ru/lab6/news/news.php';

    /** @var PDO */
    private PDO $_db;

    /** @var array */
    private array $items = [];

    public function __construct()
    {
        $path = __DIR__ . '/' . self::DB_NAME;

        // База считается существующей, только если файл есть и не пуст
        $isNew = !file_exists($path) || filesize($path) === 0;

        try {
            $this->_db = new PDO('sqlite:' . $path);
            $this->_db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->_db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            if ($isNew || !$this->schemaExists()) {
                $this->createSchema();
            }

            $this->getCategories();
        } catch (PDOException $e) {
            error_log('NewsDB: ' . $e->getMessage());
            throw new RuntimeException(
                'Невозможно создать базу данных: ' . $e->getMessage(),
                0,
                $e
            );
        }
    }

    public function __destruct()
    {
        unset($this->_db);
    }

    protected function getDb(): PDO
    {
        return $this->_db;
    }

    public function getIterator(): ArrayIterator
    {
        return new ArrayIterator($this->items);
    }

    private function getCategories(): void
    {
        try {
            $stmt = $this->_db->query('SELECT id, name FROM category ORDER BY id');
            foreach ($stmt->fetchAll() as $row) {
                $this->items[(int)$row['id']] = (string)$row['name'];
            }
        } catch (PDOException $e) {
            // Категории не критичны для работы формы
        }
    }

    public function saveNews($title, $category, $description, $source): bool
    {
        try {
            $sql = 'INSERT INTO msgs (title, category, description, source, datetime)
                    VALUES (:title, :category, :description, :source, :datetime)';
            $stmt = $this->_db->prepare($sql);
            $stmt->execute([
                ':title'       => (string)$title,
                ':category'    => (int)$category,
                ':description' => (string)$description,
                ':source'      => (string)$source,
                ':datetime'    => time(),
            ]);

            $this->createRss();
            return true;
        } catch (PDOException $e) {
            error_log('saveNews: ' . $e->getMessage());
            return false;
        }
    }

    public function getNews(): array|false
    {
        $sql = 'SELECT msgs.id AS id, title, category.name AS category,
                       description, source, datetime
                FROM msgs, category
                WHERE category.id = msgs.category
                ORDER BY msgs.id DESC';

        try {
            $stmt = $this->_db->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('getNews: ' . $e->getMessage());
            return false;
        }
    }

    public function deleteNews($id): bool
    {
        try {
            $stmt = $this->_db->prepare('DELETE FROM msgs WHERE id = :id');
            $stmt->execute([':id' => (int)$id]);

            if ($stmt->rowCount() === 0) {
                return false;
            }

            $this->createRss();
            return true;
        } catch (PDOException $e) {
            error_log('deleteNews: ' . $e->getMessage());
            return false;
        }
    }

    public function createRss(): bool
    {
        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;
        $dom->preserveWhiteSpace = false;

        $stylesheet = $dom->createProcessingInstruction(
            'xml-stylesheet',
            'type="text/xsl" href="rss.xsl"'
        );
        $dom->appendChild($stylesheet);

        $rss = $dom->appendChild($dom->createElement('rss'));
        $rss->appendChild($dom->createAttribute('version'))->value = '2.0';

        $channel = $rss->appendChild($dom->createElement('channel'));

        $channel->appendChild($dom->createElement('title'))
                ->appendChild($dom->createTextNode(self::RSS_TITLE));

        $channel->appendChild($dom->createElement('link'))
                ->appendChild($dom->createTextNode(self::RSS_LINK));

        $channel->appendChild($dom->createElement('description'))
                ->appendChild($dom->createTextNode('Новостная лента учебного приложения'));

        $newsItems = $this->getNews();

        if ($newsItems !== false) {
            foreach ($newsItems as $news) {
                $item = $channel->appendChild($dom->createElement('item'));

                $item->appendChild($dom->createElement('title'))
                     ->appendChild($dom->createTextNode((string)$news['title']));

                $url = self::RSS_LINK . '?id=' . (int)$news['id'];

                $item->appendChild($dom->createElement('link'))
                     ->appendChild($dom->createTextNode($url));

                $guid = $item->appendChild($dom->createElement('guid'));
                $guid->appendChild($dom->createTextNode($url));
                $guid->setAttribute('isPermaLink', 'true');

                $descEl = $item->appendChild($dom->createElement('description'));
                $parts = explode(']]>', (string)$news['description']);
                $last = count($parts) - 1;
                foreach ($parts as $i => $part) {
                    if ($i > 0) {
                        $part = '>' . $part;
                    }
                    if ($i < $last) {
                        $part .= ']]';
                    }
                    $descEl->appendChild($dom->createCDATASection($part));
                }

                $item->appendChild($dom->createElement('pubDate'))
                     ->appendChild($dom->createTextNode(
                         date(DATE_RSS, (int)$news['datetime'])
                     ));

                $item->appendChild($dom->createElement('category'))
                     ->appendChild($dom->createTextNode((string)$news['category']));
            }
        }

        return $dom->save(__DIR__ . '/' . self::RSS_NAME) !== false;
    }

    private function schemaExists(): bool
    {
        try {
            $stmt = $this->_db->query(
                "SELECT COUNT(*) FROM sqlite_master
                 WHERE type = 'table' AND name IN ('msgs', 'category')"
            );
            return (int)$stmt->fetchColumn() === 2;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Создание БД, таблиц и заполнение справочника категорий
     * в одной транзакции. При любой ошибке — откат и исключение.
     */
    private function createSchema(): void
    {
        $this->_db->beginTransaction();

        try {
            $this->_db->exec(
                'CREATE TABLE IF NOT EXISTS msgs(
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    title TEXT,
                    category INTEGER,
                    description TEXT,
                    source TEXT,
                    datetime INTEGER
                )'
            );

            $this->_db->exec(
                'CREATE TABLE IF NOT EXISTS category(
                    id INTEGER,
                    name TEXT
                )'
            );

            $count = (int)$this->_db->query('SELECT COUNT(*) FROM category')
                                     ->fetchColumn();

            if ($count === 0) {
                $this->_db->exec(
                    "INSERT INTO category (id, name)
                     SELECT 1 AS id, 'Политика' AS name
                     UNION SELECT 2 AS id, 'Культура' AS name
                     UNION SELECT 3 AS id, 'Спорт' AS name"
                );
            }

            $this->_db->commit();
        } catch (PDOException $e) {
            $this->_db->rollBack();
            error_log('createSchema: ' . $e->getMessage());
            throw new RuntimeException(
                'Невозможно создать базу данных: ' . $e->getMessage(),
                0,
                $e
            );
        }
    }
}