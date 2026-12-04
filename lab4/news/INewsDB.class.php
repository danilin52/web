<?php
declare(strict_types=1);

/**
 * Интерфейс INewsDB
 * Содержит основные методы для работы с новостной лентой.
 */
interface INewsDB
{
    /**
     * Добавление новой записи в новостную ленту.
     *
     * @param string $title       Заголовок новости
     * @param string $category    Категория новости
     * @param string $description Текст новости
     * @param string $source      Источник новости
     *
     * @return boolean Результат успех/ошибка
     */
    function saveNews($title, $category, $description, $source);

    /**
     * Выборка всех записей из новостной ленты.
     *
     * @return array Результат выборки в виде массива
     */
    function getNews();

    /**
     * Удаление записи из новостной ленты.
     *
     * @param integer $id Идентификатор удаляемой записи
     *
     * @return boolean Результат успех/ошибка
     */
    function deleteNews($id);
}
