<?php
class BankAccount {
    public $holderName = "Saugat Wagle";
    protected $accountNumber = "ACC-98765";
    private $balance = 50000;

    public function showAccountDetails() {
        echo "<b>Inside BankAccount Class:</b><br>";
        echo "Holder Name (Public): " . htmlspecialchars($this->holderName, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Account No (Protected): " . htmlspecialchars($this->accountNumber, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Balance (Private): Rs. " . htmlspecialchars((string)$this->balance, ENT_QUOTES, 'UTF-8') . "<br><br>";
    }
}

class SavingsAccount extends BankAccount {
    public function showSavingsDetails() {
        echo "<b>Inside Child Class (SavingsAccount):</b><br>";
        echo "Holder Name (Public works): " . htmlspecialchars($this->holderName, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Account No (Protected works): " . htmlspecialchars($this->accountNumber, ENT_QUOTES, 'UTF-8') . "<br>";
    }
}

$account = new SavingsAccount();

$account->showAccountDetails();
$account->showSavingsDetails();

echo "<br>";

echo "<b>From Outside Class:</b><br>";
echo "Holder Name (Public): " . htmlspecialchars($account->holderName, ENT_QUOTES, 'UTF-8') . "<br>";
echo "<i>(Protected and Private properties cannot be accessed directly from outside the class).</i>";
?>