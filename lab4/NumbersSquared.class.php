<?php
declare(strict_types=1);

/**
 * Класс NumbersSquared
 * Итератор по последовательности целых чисел: при обходе
 * возвращает квадраты чисел, а ключами являются сами числа.
 */
class NumbersSquared implements Iterator
{
    /** @var int Первое число последовательности */
    private int $start;

    /** @var int Последнее число последовательности */
    private int $end;

    /** @var int Текущее число последовательности */
    private int $current;

    /**
     * @param int $start Первое число
     * @param int $end   Последнее число
     */
    public function __construct(int $start, int $end)
    {
        $this->start = $start;
        $this->end = $end;
        $this->current = $start;
    }

    /**
     * Устанавливает текущее число в начало последовательности.
     */
    public function rewind(): void
    {
        $this->current = $this->start;
    }

    /**
     * Проверяет, находится ли текущее число в пределах последовательности.
     */
    public function valid(): bool
    {
        return $this->current <= $this->end;
    }

    /**
     * Переходит к следующему числу.
     */
    public function next(): void
    {
        $this->current++;
    }

    /**
     * Возвращает текущее число — ключ итерации.
     */
    public function key(): int
    {
        return $this->current;
    }

    /**
     * Возвращает квадрат текущего числа.
     */
    public function current(): int
    {
        return $this->current ** 2;
    }
}
