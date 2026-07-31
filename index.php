<?php
// Programming Language: PHP
// Description: A basic ATM Withdrawal System running on a XAMPP local server environment.
// It initializes account balance, receives withdrawal requests via HTML form input, validates funds, and updates the balance.

// Step 1: Account Initialization
$account_balance = 500.00;
$message = "";
$message_type = "";

// Handle user withdrawal request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Step 2: User Input Processing
    if (isset($_POST['withdrawal_amount']) && is_numeric($_POST['withdrawal_amount'])) {
        $withdrawal_amount = (float)$_POST['withdrawal_amount'];

        // Step 3: Validation Logic
        if ($withdrawal_amount <= 0) {
            $message = "Invalid amount! Please enter a positive value.";
            $message_type = "error";
        } elseif ($withdrawal_amount <= $account_balance) {
            $account_balance -= $withdrawal_amount;
            $message = "Success! You have withdrawn: $" . number_format($withdrawal_amount, 2) . 
                       "<br>Your remaining account balance is: $" . number_format($account_balance, 2);
            $message_type = "success";
        } else {
            $message = "Insufficient funds!";
            $message_type = "error";
        }
    } else {
        $message = "Please enter a valid numeric withdrawal amount.";
        $message_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ATM Withdrawal System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 200px; background-color: #ffd7ff; }
        .card { background: white; padding: 20px; border-radius: 8px; width: 350px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        input[type="number"] { width: 100%; padding: 8px; margin: 10px 0; box-sizing: border-box; }
        button { background: #e78cd0; color: white; border: none; padding: 10px; width: 100%; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>

<div class="card">
    <h2>Welcome to the ATM System</h2>
    <p><strong>Current Balance:</strong> $<?php echo number_format($account_balance, 2); ?></p>

    <!-- User Input Form -->
    <form method="POST" action="">
        <label for="withdrawal_amount">Enter withdrawal amount ($):</label>
        <input type="number" step="0.01" name="withdrawal_amount" id="withdrawal_amount" required placeholder="">
        <button type="submit">Withdraw Funds</button>
    </form>

    <?php if (!empty($message)): ?>
        <hr>
        <p class="<?php echo $message_type; ?>"><?php echo $message; ?></p>
    <?php endif; ?>
</div>

</body>
</html>
