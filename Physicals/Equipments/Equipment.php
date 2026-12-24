<?php

namespace AgroManager\Physical\Equipments;

use AgroManager\Physical\Physical;
use AgroManager\Contracts\PoweredInterfase;

abstract class Equipments extends Physical implements PoweredInterfase
{
    //хук свойства уровня топлива
    public protected(set) float $fuelLevel = 0.0
    {
        set(float $value)
        {
            //ограничиваю топливо от 0 до 100
            $this->fuelLevel = max(0.0, min(100.0, $value));
        }
    }

    public function getPercentage(): float
    {
        return $this->fuelLevel;
    }

    public function refuel(float $amount): static
    {
        $this->fuelLevel += $amount;
        return $this;
    }
    
}