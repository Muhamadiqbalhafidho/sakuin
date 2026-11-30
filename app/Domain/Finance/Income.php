<?php

namespace App\Domain\Finance;

class Income extends FinancialTransaction
{
    public function applyTo(int $balance): int
    {
        return $balance + $this->getAmount();
    }
}
