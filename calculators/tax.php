<?php

$tax = null;
$netIncome = null;
$rate = null;
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $income = trim($_POST["income"]);

    // Validation
    if(empty($income)){
        $error = "Please enter your income.";
    }

    elseif(!is_numeric($income)){
        $error = "Income must be a valid number.";
    }

    elseif($income <= 0){
        $error = "Income must be greater than zero.";
    }

    else{

        // Dummy rates I'm using them for testing purposes.

        if($income <= 300000){
            $rate = 0.05; // 5%
        }
        elseif($income <= 600000){
            $rate = 0.10; // 10%
        }
        elseif($income <= 1000000){
            $rate = 0.15; // 15%
        }
        else{
            $rate = 0.20; // 20%
        }

        $tax = $income * $rate;
        $netIncome = $income - $tax;

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tax Calculator</title>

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
           class="text-2xl font-extrabold bg-gradient-to-r from-red-400 to-pink-500 bg-clip-text text-transparent">
            MultiCalc
        </a>

        <a href="../index.php"
           class="bg-red-600 hover:bg-red-700 transition-all duration-300 px-5 py-2 rounded-xl font-medium">
            Back Home
        </a>

    </div>
</nav>

<!-- Main -->
<section class="py-16 px-6">

<div class="max-w-5xl mx-auto">

    <!-- Header -->
    <div class="text-center mb-12">

        <div class="w-24 h-24 rounded-3xl bg-red-500/20 flex items-center justify-center mx-auto mb-6">
            <i class="fa-solid fa-file-invoice-dollar text-red-400 text-4xl"></i>
        </div>

        <h1 class="text-5xl font-extrabold mb-4">Tax Calculator</h1>

        <p class="text-slate-400 text-lg">
            Estimate your tax based on income brackets.
        </p>

    </div>

    <!-- Card -->
    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl">

        <form method="POST" class="space-y-6">

            <!-- Income -->
            <div>

                <label class="block mb-3 text-sm font-medium text-slate-300">
                    Annual Income
                </label>

                <div class="relative">

                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">
                        ₦
                    </span>

                    <input
                        type="number"
                        name="income"
                        placeholder="Enter your income"
                        value="<?php echo isset($_POST['income']) ? $_POST['income'] : ''; ?>"
                        class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-4 pl-10 pr-4 outline-none focus:border-red-500 transition-all duration-300"
                    >

                </div>

            </div>

            <!-- Button -->
            <button
                type="submit"
                class="w-full bg-gradient-to-r from-red-500 to-pink-600 hover:opacity-90 transition-all duration-300 py-4 rounded-2xl font-semibold text-lg shadow-lg shadow-red-500/20"
            >
                Calculate Tax
            </button>

        </form>

        <!-- Error -->
        <?php if($error): ?>
            <div class="mt-6 bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-2xl">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <!-- Result -->
        <?php if($tax !== null): ?>

            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6">
                    <p class="text-slate-400 mb-2">Tax Rate</p>
                    <h3 class="text-3xl font-extrabold text-red-400">
                        <?php echo ($rate * 100) . "%"; ?>
                    </h3>
                </div>

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6">
                    <p class="text-slate-400 mb-2">Tax Amount</p>
                    <h3 class="text-3xl font-extrabold text-pink-400">
                        ₦<?php echo number_format($tax, 2); ?>
                    </h3>
                </div>

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6">
                    <p class="text-slate-400 mb-2">Net Income</p>
                    <h3 class="text-3xl font-extrabold text-green-400">
                        ₦<?php echo number_format($netIncome, 2); ?>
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