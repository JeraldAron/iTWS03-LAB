<?php
$account1 = new BankAccount("John Doe", 10000);
$account2 = new BankAccount("Jane Smith", 10);
class BankAccount
{
    private $owner;
    private $balance;

    public function __construct($owner, $Bal)
    {
        $this->owner = $owner;
        $this->balance = $Bal;
    }
    public function getOwner()
    {
        return $this->owner;
    }
    public function getBalance()
    {
        return $this->balance;
    }
    public function setOwner($owner)
    {
        $this->owner = $owner;
    }
    public function setBalance($amount)
    {
        if ($amount < 0) {
            echo "Invalid amount. Balance cannot be negative.";
        } else {
            $this->balance = $amount;
        }
    }
    public function deposit($amount)
    {
        if ($amount <= 0) {
            echo "Invalid amount. Deposit must be greater than 0.";
        } else {
            $this->balance += $amount;
        }
    }
    public function withdraw($amount)
    {
        if ($amount <= 0) {
            echo "Invalid amount. Withdrawal must be greater than 0.";
        } elseif ($amount > $this->balance) {
            echo "Insufficient funds. Cannot withdraw more than the current balance.";
        } else {
            $this->balance -= $amount;
        }
    }
}

$account1->withdraw(5000);
$account2->deposit(1000);




















?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Bank UI</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui'],
                    },
                    colors: {
                        base: "#EEEDEA",
                        primary: "#5C59C3",
                        ink: "#2B2A52",
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-base font-sans text-ink min-h-screen flex items-center justify-center">

    <div class="max-w-4xl w-full px-6">

        <h1 class="text-3xl font-semibold tracking-tight mb-8 text-center">
            Bank Accounts Overview
        </h1>

        <div class="grid md:grid-cols-2 gap-8">

            <!-- Card 1 -->
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-neutral-200">

                <p class="text-sm text-neutral-500">Account Holder</p>
                <h2 class="text-xl font-semibold mt-1"><?php echo $account1->getOwner(); ?></h2>

                <div class="mt-6 bg-base rounded-xl p-4">
                    <p class="text-sm text-neutral-500">Current Balance</p>
                    <p class="text-2xl font-bold text-primary mt-1">
                        ₱<?= number_format($account1->getBalance()); ?>
                    </p>
                </div>

            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-neutral-200">

                <p class="text-sm text-neutral-500">Account Holder</p>

                <h2 class="text-xl font-semibold mt-1"><?= $account2->getOwner(); ?></h2>

                <div class="mt-6 bg-base rounded-xl p-4">
                    <p class="text-sm text-neutral-500">Current Balance</p>
                    <p class="text-2xl font-bold text-primary mt-1">
                        ₱<?= number_format($account2->getBalance()); ?>
                    </p>
                </div>

            </div>

        </div>

    </div>

</body>

</html>