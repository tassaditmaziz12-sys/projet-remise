<?php

class Remise
{
    private float $remise = 0.10;

    public function calcul(float $montant): float
    {
        return $montant * $this->remise;
    }
}