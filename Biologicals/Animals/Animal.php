<?php

//Указываем пространство имён, в котором находится класс Animal
namespace Animals;

//Подключаем ваш базовый класс Entity (вместо встроенного в PHP класса Dom\Entity)
require_once __DIR__ . '/Entity.php';

//Класс Animal наследует $id и $name от базового класса Entity
class Animal extends \Entity
{
    //Вес можно читать откуда угодно, но менять — только внутри класса Animal
    public private(set) float $weight
    {
        //Хук записи: проверяет, что вес не отрицательный и не равен нулю
        set(float $value)
        {
            if ($value <= 0.0)
            {
                throw new \InvalidArgumentException("Вес должен быть больше нуля");
            }
            $this->weight = $value;
        }
    }

    //Возраст можно читать и менять из любого места программы
    public float $age
    {
        //Хук записи: проверяет, что возраст не отрицательный
        set(float $value)
        {
            if ($value < 0.0)
            {
                throw new \InvalidArgumentException("Возраст не может быть меньше нуля");
            }
            //Обязательно сохраняем значение в само свойство
            $this->age = $value;
        }
    }

    //Рост животного (в метрах или сантиметрах)
    public float $height
    {
        //Хук записи: проверяет минимально допустимый рост
        set(float $value)
        {
            if ($value <= 0.0)
            {
                throw new \InvalidArgumentException("Рост должен быть больше нуля");
            }
            $this->height = $value;
        }
    }

    //Конструктор принимает данные для родителя (id, name) и свои параметры
    public function __construct(string $id, string $name, float $weight, float $age, float $height = 1.0)
    {
        //Сначала передаём id и name в конструктор родительского класса Entity
        parent::__construct($id, $name);

        //Затем сохраняем свои свойства (сработают хуки выше)
        $this->weight = $weight;
        $this->age = $age;
        $this->height = $height;
    }

    //Возвращает красивую строку с описанием животного
    public function describe(): string
    {
        return sprintf(
            '%s "%s": %.1f kg, %d y.o',
            static::class,
            $this->name,
            $this->weight,
            $this->age
        );
    }

    //Заготовка метода для определения или возврата пола животного
    public function gender(): string
    {
        return "Unknown";
    }
}
