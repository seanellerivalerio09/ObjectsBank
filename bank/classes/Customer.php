<?php

// NAME: Valerio, Sean Elleri C.
// SECTION & SUBJECT: CYB-201 | 6DWEB
// DATE: January 15, 2026

class Customer {
    public string $firstName;
    public string $lastName;
    public string $emailAddress;
    public array $accountList;

    public function __construct(
        string $firstName,
        string $lastName,
        string $emailAddress,
        array $accountList
    ) {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->emailAddress = $emailAddress;
        $this->accountList = $accountList;
    }

    public function getFullName(): string {
        return $this->firstName . ' ' . $this->lastName;
    }
}
?>
