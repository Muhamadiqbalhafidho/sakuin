<?php

namespace App\Domain\Finance;

use InvalidArgumentException;

abstract class FinancialTransaction
{
    private int $amount;

    public function __construct(int $amount)
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException(
                'Nominal transaksi harus lebih dari nol.'
            );
        }

        $this->amount = $amount;
    }

    public function getAmount(): int
    {
        return $this->amount;
    }

    abstract public function applyTo(int $balance): int;
}
