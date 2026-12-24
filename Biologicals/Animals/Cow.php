<?php

//Подключаем родительский класс Animal из пространства имён Animals
use Animals\Animal;

//Подключаем файл с классом Animal (если не используется автозагрузка)
require_once __DIR__ . '/Animal.php';

//Класс Cow (Корова) наследует общие свойства и методы от класса Animal
class Cow extends Animal
{
    //Конструктор срабатывает при создании коровы и задаёт значения по умолчанию
    public function __construct(string $name = "Cow", float $weight = 50, int $age = 10)
    {
        //Вызываем конструктор родительского класса Animal
        parent::__construct($name, $weight, $age);
    }

    //Метод описывает, как корова передвигается
    public function move(): string
    {
        return "{$this->name} walks slowly in the pasture";
    }

    //Метод возвращает звук, который издаёт корова
    public function sound(): string
    {
        return "{$this->name} moos loudly";
    }
}
