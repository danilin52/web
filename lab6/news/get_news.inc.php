<?php
declare(strict_types=1);

/**
 * Вывод новостной ленты.
 *
 * @var NewsDB $news
 * @var string $errMsg
 */

$newsItems = $news->getNews();

if ($newsItems === false) {
    $errMsg = 'Произошла ошибка при выводе новостной ленты';
    echo '<div class="error">' . $errMsg . '</div>';
} else {
    $count = count($newsItems);
    echo '<h2>Всего новостей: ' . $count . '</h2>';

    // Просмотр одной новости по ссылке news.php?id=N
    $singleId = null;
    if (isset($_GET['id'])) {
        $singleId = filter_var(
            $_GET['id'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($singleId === false) {
            echo '<div class="error">Некорректный идентификатор новости</div>';
        }
    }

    $found = null;
    if (is_int($singleId)) {
        foreach ($newsItems as $item) {
            if ((int)$item['id'] === $singleId) {
                $found = $item;
                break;
            }
        }

        if ($found === null) {
            echo '<div class="error">Новость не найдена</div>';
        }
    }

    /**
     * Формирует HTML одной новости.
     */
    $renderItem = static function (array $item): string {
        $id          = (int)$item['id'];
        $title       = htmlspecialchars((string)$item['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $category    = htmlspecialchars((string)$item['category'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $description = nl2br(htmlspecialchars((string)$item['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
        $source      = htmlspecialchars((string)$item['source'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $timestamp   = (int)$item['datetime'];
        $datetime    = date('d.m.Y H:i', $timestamp);
        $isoDate     = date('c', $timestamp);

        $html  = '<article class="news-item" id="news-' . $id . '">';
        $html .= '<div class="news-head">';
        $html .= '<h3>' . $title . '</h3>';
        $html .= '<span class="badge">' . $category . '</span>';
        $html .= '</div>';
        $html .= '<p class="description">' . $description . '</p>';
        $html .= '<p class="source"><strong>Источник:</strong> ' . $source . '</p>';
        $html .= '<div class="news-footer">';
        $html .= '<time datetime="' . $isoDate . '">' . $datetime . '</time>';
        $html .= '<span class="actions">';
        $html .= '<a href="news.php?id=' . $id . '#news-' . $id . '">Подробнее</a>';
        $html .= '<a class="delete" href="news.php?del_id=' . $id . '" rel="nofollow"'
               . ' onclick="return confirm(\'Удалить эту новость?\');">Удалить</a>';
        $html .= '</span>';
        $html .= '</div>';
        $html .= '</article>';

        return $html;
    };

    if (is_array($found)) {
        echo '<p class="back"><a href="news.php">&larr; Ко всем новостям</a></p>';
        echo $renderItem($found);
    } elseif ($count === 0) {
        echo '<p class="empty">Новостей пока нет. Добавьте первую!</p>';
    } else {
        foreach ($newsItems as $item) {
            echo $renderItem($item);
        }
    }
}
