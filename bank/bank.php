<?php

// NAME: Valerio, Sean Elleri C.
// SECTION & SUBJECT: CYB-201 | 6DWEB
// DATE: January 15, 2026

include 'includes/header.php';
include 'classes/Account.php';
include 'classes/Customer.php';

$accountSavings = new Account(00000001, 'Savings', 2000);
$accountChecking = new Account(00000002, 'Checking', 2000);
$accountMM = new Account(00000003, 'Money Market', 2000);
$accountSalary = new Account(00000004, 'Salary', 2000);

$accountChecking->withdraw(2500);
$accountMM->deposit(10000);
$accountSalary->withdraw(500);

$customerAccounts = [
    $accountSavings,
    $accountChecking,
    $accountMM,
    $accountSalary
];

$customer = new Customer(
    'Sean Elleri',
    'Valerio',
    'seanellerivalerio@gmail.com',
    $customerAccounts
);
?>

<h2>NAME: <?= $customer->getFullName(); ?></h2>

<table>
    <tr>
        <th>Account Number</th>
        <th>Account Type</th>
        <th>Balance</th>
    </tr>

    <?php foreach ($customer->accountList as $account) { ?>
        <tr>
            <td><?= $account->accountNo; ?></td>
            <td><?= $account->accountType; ?></td>

            <?php if ($account->accountBalance >= 0) { ?>
                <td class="credit">Php <?= $account->accountBalance; ?></td>
            <?php } else { ?>
                <td class="overdrawn">Php <?= $account->accountBalance; ?></td>
            <?php } ?>
        </tr>
    <?php } ?>
</table>

<?php include 'includes/footer.php'; ?>
