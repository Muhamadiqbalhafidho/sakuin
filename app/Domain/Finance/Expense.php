<?php

namespace App\Domain\Finance;

class Expense extends FinancialTransaction
{
    public function applyTo(int $balance): int
    {
        return $balance - $this->getAmount();
    }
}
