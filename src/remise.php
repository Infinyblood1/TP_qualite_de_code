<?php

class Remise
{
    private float $remise;

    public function __construct(float $taux = 10)
    {
        $this->remise = $taux;
    }

    public function calculer(float $montant): float
    {
        return $montant * ($this->remise / 100);
    }
}