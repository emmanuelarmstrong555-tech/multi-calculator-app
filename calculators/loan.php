<?php

$monthlyPayment = null;
$totalPayment = null;
$totalInterest = null;
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $loanAmount = trim($_POST["loanAmount"]);
    $interestRate = trim($_POST["interestRate"]);
    $loanTerm = trim($_POST["loanTerm"]);

    // Validation
    if(empty($loanAmount) || empty($interestRate) || empty($loanTerm)){

        $error = "Please fill in all fields.";

    }

    elseif(!is_numeric($loanAmount) || !is_numeric($interestRate) || !is_numeric($loanTerm)){

        $error = "Inputs must be valid numbers.";

    }

    elseif($loanAmount <= 0 || $interestRate <= 0 || $loanTerm <= 0){

        $error = "Values must be greater than zero.";

    }

    else{

        // Monthly Interest Rate
        $monthlyRate = ($interestRate / 100) / 12;

        // Loan Duration in Months
        $months = $loanTerm * 12;

        // EMI Formula
        $monthlyPayment = ($loanAmount * $monthlyRate * pow(1 + $monthlyRate, $months))
            / (pow(1 + $monthlyRate, $months) - 1);

        // Total Payment
        $totalPayment = $monthlyPayment * $months;

        // Total Interest
        $totalInterest = $totalPayment - $loanAmount;

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Loan Calculator</title>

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

        body{
            font-family: 'Inter', sans-serif;
        }

    </style>

</head>

<body class="bg-slate-950 text-white min-h-screen">

    <!-- Navbar -->
    <nav class="border-b border-slate-800 bg-slate-900/70 backdrop-blur-lg sticky top-0 z-50">

        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <!-- Logo -->
            <a href="../index.php"
                class="text-2xl font-extrabold bg-gradient-to-r from-green-400 to-emerald-500 bg-clip-text text-transparent">

                MultiCalc

            </a>

            <!-- Back Button -->
            <a href="../index.php"
                class="bg-green-600 hover:bg-green-700 transition-all duration-300 px-5 py-2 rounded-xl font-medium">

                Back Home

            </a>

        </div>

    </nav>

    <!-- Main Section -->
    <section class="py-16 px-6">

        <div class="max-w-5xl mx-auto">

            <!-- Header -->
            <div class="text-center mb-12">

                <div class="w-24 h-24 rounded-3xl bg-green-500/20 flex items-center justify-center mx-auto mb-6">

                    <i class="fa-solid fa-money-bill-wave text-green-400 text-4xl"></i>

                </div>

                <h1 class="text-5xl font-extrabold mb-4">

                    Loan Calculator

                </h1>

                <p class="text-slate-400 text-lg">

                    Estimate your monthly loan repayment and total interest.

                </p>

            </div>

            <!-- Card -->
            <div class="bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl">

                <form method="POST" class="space-y-6">

                    <!-- Loan Amount -->
                    <div>

                        <label class="block mb-3 text-sm font-medium text-slate-300">

                            Loan Amount

                        </label>

                        <div class="relative">

                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">

                                <i class="fa-solid fa-naira-sign"></i>

                            </span>

                            <input
                                type="number"
                                step="0.01"
                                name="loanAmount"
                                placeholder="Enter loan amount"
                                value="<?php echo $_POST['loanAmount'] ?? '' ?>"
                                class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-4 pl-12 pr-4 outline-none focus:border-green-500 transition-all duration-300"
                            > 

                        </div>

                    </div>

                    <!-- Interest Rate -->
                    <div>

                        <label class="block mb-3 text-sm font-medium text-slate-300">

                            Annual Interest Rate (%)

                        </label>

                        <div class="relative">

                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">

                                <i class="fa-solid fa-percent"></i>

                            </span>

                            <input
                                type="number"
                                step="0.1"
                                name="interestRate"
                                placeholder="Enter interest rate"
                                value="<?php echo $_POST['interestRate'] ?? ''?>"
                                class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-4 pl-12 pr-4 outline-none focus:border-green-500 transition-all duration-300"
                            >

                        </div>

                    </div>

                    <!-- Loan Term -->
                    <div>

                        <label class="block mb-3 text-sm font-medium text-slate-300">

                            Loan Term (Years)

                        </label>

                        <div class="relative">

                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">

                                <i class="fa-solid fa-calendar"></i>

                            </span>

                            <input
                                type="number"
                                name="loanTerm"
                                placeholder="Enter loan duration"
                                value="<?php echo $_POST['loanTerm'] ?? '' ?>"
                                class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-4 pl-12 pr-4 outline-none focus:border-green-500 transition-all duration-300"
                            >

                        </div>

                    </div>

                    <!-- Button -->
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-green-500 to-emerald-600 hover:opacity-90 transition-all duration-300 py-4 rounded-2xl font-semibold text-lg shadow-lg shadow-green-500/20"
                    >

                        Calculate Loan

                    </button>

                </form>

                <!-- Error -->
                <?php if($error): ?>

                    <div class="mt-6 bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-2xl">

                        <?php echo $error; ?>

                    </div>

                <?php endif; ?>

                <!-- Results -->
                <?php if($monthlyPayment): ?>

                    <div class="mt-8">

                        <h2 class="text-2xl font-bold mb-6">

                            Loan Summary

                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                            <!-- Monthly Payment -->
                            <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6">

                                <p class="text-slate-400 mb-2">

                                    Monthly Payment

                                </p>

                                <h3 class="text-3xl font-extrabold text-green-400">

                                    ₦<?php echo number_format($monthlyPayment, 2); ?>

                                </h3>

                            </div>

                            <!-- Total Payment -->
                            <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6">

                                <p class="text-slate-400 mb-2">

                                    Total Payment

                                </p>

                                <h3 class="text-3xl font-extrabold text-emerald-400">

                                    ₦<?php echo number_format($totalPayment, 2); ?>

                                </h3>

                            </div>

                            <!-- Interest -->
                            <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6">

                                <p class="text-slate-400 mb-2">

                                    Total Interest

                                </p>

                                <h3 class="text-3xl font-extrabold text-yellow-400">

                                    ₦<?php echo number_format($totalInterest, 2); ?>

                                </h3>

                            </div>

                        </div>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </section>

    <!-- Footer -->
    <footer class="border-t border-slate-800 mt-20">

        <div class="max-w-7xl mx-auto px-6 py-8 text-center text-slate-500">

            © 2026 MultiCalc Suite

        </div>

    </footer>

</body>
</html>