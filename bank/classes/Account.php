<?php

// NAME: Valerio, Sean Elleri C.
// SECTION & SUBJECT: CYB-201 | 6DWEB
// DATE: January 15, 2026

class Account {
    public int $accountNo;
    public string $accountType;
    public float $accountBalance;

    public function __construct(int $accountNo, string $accountType, float $accountBalance) {
        $this->accountNo = $accountNo;
        $this->accountType = $accountType;
        $this->accountBalance = $accountBalance;
    }

    public function deposit(float $amount): float {
        $this->accountBalance += $amount;
        return $this->accountBalance;
    }

    public function withdraw(float $amount): float {
        $this->accountBalance -= $amount;
        return $this->accountBalance;
    }
}
?>
