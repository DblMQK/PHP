<?php
namespace AgroManager\Contracts;
interface PoweredInterfase
{
    public function getPercentage(): float;
    public function refuel(float $amount): static;
    
}