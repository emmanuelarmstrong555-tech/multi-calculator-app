<?php

$result = null;
$error = "";

$rates = [
    "USD" => 1,
    "EUR" => 0.92,
    "GBP" => 0.79,
    "NGN" => 1500,
    "GHS" => 12.5,
    "ZAR" => 18.3
];

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $amount = trim($_POST["amount"]);
    $from = $_POST["from"];
    $to = $_POST["to"];

    // Validation
    if(empty($amount) || empty($from) || empty($to)){
        $error = "Please fill in all fields.";
    }

    elseif(!is_numeric($amount)){
        $error = "Amount must be a valid number.";
    }

    elseif($amount <= 0){
        $error = "Amount must be greater than zero.";
    }

    elseif(!isset($rates[$from]) || !isset($rates[$to])){
        $error = "Invalid currency selected.";
    }

    else{

        // Convert to USD first
        $usdAmount = $amount / $rates[$from];

        // Convert from USD to target currency
        $result = $usdAmount * $rates[$to];

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Currency Converter</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/css/styles.css">

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>

</head>

<body class="bg-slate-950 text-white min-h-screen">

<!-- Navbar -->
<nav class="border-b border-slate-800 bg-slate-900/70 backdrop-blur-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

        <a href="../index.php"
           class="text-2xl font-extrabold bg-gradient-to-r from-orange-400 to-yellow-500 bg-clip-text text-transparent">
            MultiCalc
        </a>

        <a href="../index.php"
           class="bg-orange-600 hover:bg-orange-700 transition-all duration-300 px-5 py-2 rounded-xl font-medium">
            Back Home
        </a>

    </div>
</nav>

<!-- Main -->
<section class="py-16 px-6">

<div class="max-w-5xl mx-auto">

    <!-- Header -->
    <div class="text-center mb-12">

        <div class="w-24 h-24 rounded-3xl bg-orange-500/20 flex items-center justify-center mx-auto mb-6">
            <i class="fa-solid fa-coins text-orange-400 text-4xl"></i>
        </div>

        <h1 class="text-5xl font-extrabold mb-4">
            Currency Converter
        </h1>

        <p class="text-slate-400 text-lg">
            Convert between major world currencies instantly.
        </p>

    </div>

    <!-- Card -->
    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl">

        <form method="POST" class="space-y-6">

            <!-- Amount -->
            <div>

                <label class="block mb-3 text-sm font-medium text-slate-300">
                    Amount
                </label>

                <input
                    type="number"
                    step="0.01"
                    name="amount"
                    placeholder="Enter amount"
                    value="<?php echo isset($_POST['amount']) ? $_POST['amount'] : ''; ?>"
                    class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-4 px-4 outline-none focus:border-orange-500 transition-all duration-300"
                >

            </div>

            <!-- From -->
            <div>

                <label class="block mb-3 text-sm font-medium text-slate-300">
                    From Currency
                </label>

                <select name="from"
                    class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-4 px-4 outline-none focus:border-orange-500">

                    <?php foreach($rates as $key => $value): ?>
                        <option value="<?php echo $key; ?>"
                            <?php if(isset($_POST['from']) && $_POST['from'] == $key) echo "selected"; ?>>
                            <?php echo $key; ?>
                        </option>
                    <?php endforeach; ?>

                </select>

            </div>

            <!-- To -->
            <div>

                <label class="block mb-3 text-sm font-medium text-slate-300">
                    To Currency
                </label>

                <select name="to"
                    class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-4 px-4 outline-none focus:border-orange-500">

                    <?php foreach($rates as $key => $value): ?>
                        <option value="<?php echo $key; ?>"
                            <?php if(isset($_POST['to']) && $_POST['to'] == $key) echo "selected"; ?>>
                            <?php echo $key; ?>
                        </option>
                    <?php endforeach; ?>

                </select>

            </div>

            <!-- Button -->
            <button
                type="submit"
                class="w-full bg-gradient-to-r from-orange-500 to-yellow-500 hover:opacity-90 transition-all duration-300 py-4 rounded-2xl font-semibold text-lg text-black shadow-lg shadow-orange-500/20"
            >
                Convert Currency
            </button>

        </form>

        <!-- Error -->
        <?php if($error): ?>
            <div class="mt-6 bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-2xl">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <!-- Result -->
        <?php if($result !== null): ?>

            <div class="mt-8 bg-slate-950 border border-slate-800 rounded-3xl p-8 text-center">

                <p class="text-slate-400 mb-3">Converted Amount</p>

                <h2 class="text-5xl font-extrabold text-orange-400">
                    <?php echo number_format($result, 2); ?>
                </h2>

                <p class="text-slate-500 mt-4">
                    Conversion completed successfully
                </p>

            </div>

        <?php endif; ?>

    </div>

</div>

</section>

<!-- Footer -->
<footer class="border-t border-slate-800 mt-20 text-center py-8 text-slate-500">
    © 2026 MultiCalc Suite
</footer>

</body>
</html>