<?php

class Remise
{
    private float $taux;

    public function __construct(float $taux = 10)
    {
        $this->taux = $taux;
    }

    public function calculer(float $montant): float
    {
        return $montant * ($this->taux / 100);
    }
}