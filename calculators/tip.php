<?php

$tipAmount = null;
$totalBill = null;
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $bill = trim($_POST["bill"]);
    $tipPercent = trim($_POST["tipPercent"]);

    // Validation
    if(empty($bill) || empty($tipPercent)){
        $error = "Please fill in all fields.";
    }

    elseif(!is_numeric($bill) || !is_numeric($tipPercent)){
        $error = "Inputs must be valid numbers.";
    }

    elseif($bill <= 0 || $tipPercent < 0){
        $error = "Bill must be greater than 0 and tip cannot be negative.";
    }

    else{

        $tipAmount = ($tipPercent / 100) * $bill;
        $totalBill = $bill + $tipAmount;

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tip Calculator</title>

    <!-- TailwindCSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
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
           class="text-2xl font-extrabold bg-gradient-to-r from-emerald-400 to-teal-500 bg-clip-text text-transparent">
            MultiCalc
        </a>

        <a href="../index.php"
           class="bg-emerald-600 hover:bg-emerald-700 transition-all duration-300 px-5 py-2 rounded-xl font-medium">
            Back Home
        </a>

    </div>
</nav>

<!-- Main -->
<section class="py-16 px-6">

<div class="max-w-5xl mx-auto">

    <!-- Header -->
    <div class="text-center mb-12">

        <div class="w-24 h-24 rounded-3xl bg-emerald-500/20 flex items-center justify-center mx-auto mb-6">
            <i class="fa-solid fa-utensils text-emerald-400 text-4xl"></i>
        </div>

        <h1 class="text-5xl font-extrabold mb-4">
            Tip Calculator
        </h1>

        <p class="text-slate-400 text-lg">
            Quickly calculate tips and total bill split.
        </p>

    </div>

    <!-- Card -->
    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl">

        <form method="POST" class="space-y-6">

            <!-- Bill -->
            <div>

                <label class="block mb-3 text-sm font-medium text-slate-300">
                    Bill Amount
                </label>

                <input
                    type="number"
                    step="0.01"
                    name="bill"
                    placeholder="Enter bill amount"
                    value="<?php echo isset($_POST['bill']) ? $_POST['bill'] : ''; ?>"
                    class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-4 px-4 outline-none focus:border-emerald-500 transition-all duration-300"
                >

            </div>

            <!-- Tip % -->
            <div>

                <label class="block mb-3 text-sm font-medium text-slate-300">
                    Tip Percentage (%)
                </label>

                <input
                    type="number"
                    step="0.1"
                    name="tipPercent"
                    placeholder="Enter tip percentage"
                    value="<?php echo isset($_POST['tipPercent']) ? $_POST['tipPercent'] : ''; ?>"
                    class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-4 px-4 outline-none focus:border-emerald-500 transition-all duration-300"
                >

            </div>

            <!-- Button -->
            <button
                type="submit"
                class="w-full bg-gradient-to-r from-emerald-500 to-teal-500 hover:opacity-90 transition-all duration-300 py-4 rounded-2xl font-semibold text-lg shadow-lg shadow-emerald-500/20"
            >
                Calculate Tip
            </button>

        </form>

        <!-- Error -->
        <?php if($error): ?>
            <div class="mt-6 bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-2xl">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <!-- Result -->
        <?php if($tipAmount !== null): ?>

            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6">
                    <p class="text-slate-400 mb-2">Tip Amount</p>
                    <h3 class="text-4xl font-extrabold text-emerald-400">
                        ₦<?php echo number_format($tipAmount, 2); ?>
                    </h3>
                </div>

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6">
                    <p class="text-slate-400 mb-2">Total Bill</p>
                    <h3 class="text-4xl font-extrabold text-teal-400">
                        ₦<?php echo number_format($totalBill, 2); ?>
                    </h3>
                </div>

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