<?php

$grossSalary = null;
$deductions = null;
$netSalary = null;
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $basic = trim($_POST["basic"]);
    $allowance = trim($_POST["allowance"]);
    $tax = trim($_POST["tax"]);
    $pension = trim($_POST["pension"]);

    // Validation
    if(
        empty($basic) || empty($allowance) ||
        empty($tax) || empty($pension)
    ){
        $error = "Please fill in all fields.";
    }

    elseif(
        !is_numeric($basic) || !is_numeric($allowance) ||
        !is_numeric($tax) || !is_numeric($pension)
    ){
        $error = "All inputs must be valid numbers.";
    }

    elseif(
        $basic < 0 || $allowance < 0 ||
        $tax < 0 || $pension < 0
    ){
        $error = "Values cannot be negative.";
    }

    else{

        // Gross salary
        $grossSalary = $basic + $allowance;

        // Deductions
        $taxAmount = ($tax / 100) * $grossSalary;
        $pensionAmount = ($pension / 100) * $grossSalary;

        $deductions = $taxAmount + $pensionAmount;

        // Net salary
        $netSalary = $grossSalary - $deductions;

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Salary Calculator</title>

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
           class="text-2xl font-extrabold bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent">
            MultiCalc
        </a>

        <a href="../index.php"
           class="bg-cyan-600 hover:bg-cyan-700 transition-all duration-300 px-5 py-2 rounded-xl font-medium">
            Back Home
        </a>

    </div>
</nav>

<!-- Main -->
<section class="py-16 px-6">

<div class="max-w-5xl mx-auto">

    <!-- Header -->
    <div class="text-center mb-12">

        <div class="w-24 h-24 rounded-3xl bg-cyan-500/20 flex items-center justify-center mx-auto mb-6">
            <i class="fa-solid fa-wallet text-cyan-400 text-4xl"></i>
        </div>

        <h1 class="text-5xl font-extrabold mb-4">Salary Calculator</h1>

        <p class="text-slate-400 text-lg">
            Compute gross salary, deductions, and net salary.
        </p>

    </div>

    <!-- Card -->
    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl">

        <form method="POST" class="space-y-6">

            <!-- Basic -->
            <div>
                <label class="block mb-3 text-sm font-medium text-slate-300">
                    Basic Salary
                </label>

                <input
                    type="number"
                    name="basic"
                    placeholder="Enter basic salary"
                    value="<?php echo isset($_POST['basic']) ? $_POST['basic'] : ''; ?>"
                    class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-4 px-4 outline-none focus:border-cyan-500 transition-all duration-300"
                >
            </div>

            <!-- Allowance -->
            <div>
                <label class="block mb-3 text-sm font-medium text-slate-300">
                    Allowance
                </label>

                <input
                    type="number"
                    name="allowance"
                    placeholder="Enter allowance"
                    value="<?php echo isset($_POST['allowance']) ? $_POST['allowance'] : ''; ?>"
                    class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-4 px-4 outline-none focus:border-cyan-500 transition-all duration-300"
                >
            </div>

            <!-- Tax % -->
            <div>
                <label class="block mb-3 text-sm font-medium text-slate-300">
                    Tax (%)
                </label>

                <input
                    type="number"
                    name="tax"
                    placeholder="Enter tax percentage"
                    value="<?php echo isset($_POST['tax']) ? $_POST['tax'] : ''; ?>"
                    class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-4 px-4 outline-none focus:border-cyan-500 transition-all duration-300"
                >
            </div>

            <!-- Pension % -->
            <div>
                <label class="block mb-3 text-sm font-medium text-slate-300">
                    Pension (%)
                </label>

                <input
                    type="number"
                    name="pension"
                    placeholder="Enter pension percentage"
                    value="<?php echo isset($_POST['pension']) ? $_POST['pension'] : ''; ?>"
                    class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-4 px-4 outline-none focus:border-cyan-500 transition-all duration-300"
                >
            </div>

            <!-- Button -->
            <button
                type="submit"
                class="w-full bg-gradient-to-r from-cyan-500 to-blue-600 hover:opacity-90 transition-all duration-300 py-4 rounded-2xl font-semibold text-lg shadow-lg shadow-cyan-500/20"
            >
                Calculate Salary
            </button>

        </form>

        <!-- Error -->
        <?php if($error): ?>
            <div class="mt-6 bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-2xl">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <!-- Result -->
        <?php if($netSalary !== null): ?>

            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6">
                    <p class="text-slate-400 mb-2">Gross Salary</p>
                    <h3 class="text-3xl font-extrabold text-cyan-400">
                        ₦<?php echo number_format($grossSalary, 2); ?>
                    </h3>
                </div>

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6">
                    <p class="text-slate-400 mb-2">Total Deductions</p>
                    <h3 class="text-3xl font-extrabold text-blue-400">
                        ₦<?php echo number_format($deductions, 2); ?>
                    </h3>
                </div>

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6">
                    <p class="text-slate-400 mb-2">Net Salary</p>
                    <h3 class="text-3xl font-extrabold text-green-400">
                        ₦<?php echo number_format($netSalary, 2); ?>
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