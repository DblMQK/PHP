<?php

//Подключаем класс Animal из пространства имён Animals
use Animals\Animal;

//Загружаем файл с описанием родительского класса (добавил слэш '/' перед именем файла)
require_once __DIR__ . '/Animals.php';

//Класс Wolf (Волк) наследует все свойства и методы от класса Animal
class Wolf extends Animal
{
    //Конструктор срабатывает при создании волка; если данные не передали, берёт значения по умолчанию
    public function __construct(string $name = "Wolf", float $weight = 45, int $age = 4)
    {
        //Передаём полученные параметры в конструктор родительского класса Animal
        parent::__construct($name, $weight, $age);
    }

    //Метод описывает, как волк передвигается (переопределяет метод родителя)
    public function move(): string
    {
        return "{$this->name} runs fast in a pack";
    }

    //Метод возвращает звук, который издаёт волк (переопределяет метод родителя)
    public function sound(): string
    {
        return "{$this->name} howls at the moon";
    }
}
