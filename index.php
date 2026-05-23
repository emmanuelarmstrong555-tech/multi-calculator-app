<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Multi Calculator Suite</title>

    <!-- TailwindCSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/styles.css">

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
            <div>
                <h1 class="text-2xl font-extrabold bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">
                    MultiCalc
                </h1>
            </div>

            <!-- Button -->
            <button class="bg-blue-600 hover:bg-blue-700 transition-all duration-300 px-5 py-2 rounded-xl font-medium">
                Dashboard
            </button>

        </div>

    </nav>

    <!-- Hero Section -->
    <section class="py-16 px-6">

        <div class="max-w-7xl mx-auto">

            <!-- Heading -->
            <div class="text-center mb-14">

                <h1 class="text-5xl md:text-6xl font-extrabold leading-tight mb-6">

                    Modern

                    <span class="bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">
                        Calculator Suite
                    </span>

                </h1>

                <p class="text-slate-400 text-lg max-w-2xl mx-auto">
                    Fast, accurate and responsive calculators built with PHP and TailwindCSS.
                </p>

            </div>

            <!-- Calculator Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

                <!-- BMI Calculator -->
                <a href="calculators/bmi.php"
                    class="group bg-slate-900 border border-slate-800 rounded-3xl p-7 hover:border-blue-500 hover:-translate-y-2 transition-all duration-300 shadow-lg hover:shadow-blue-500/10">

                    <div class="w-16 h-16 rounded-2xl bg-blue-500/20 flex items-center justify-center mb-6">

                        <i class="fa-solid fa-heart-pulse text-blue-400 text-2xl"></i>

                    </div>

                    <h2 class="text-2xl font-bold mb-3">
                        BMI Calculator
                    </h2>

                    <p class="text-slate-400 mb-6">
                        Calculate body mass index using weight and height.
                    </p>

                    <span class="text-blue-400 font-semibold group-hover:translate-x-2 inline-block transition-all duration-300">
                        Open Calculator →
                    </span>

                </a>

                <!-- Loan Calculator -->
                <a href="calculators/loan.php"
                    class="group bg-slate-900 border border-slate-800 rounded-3xl p-7 hover:border-green-500 hover:-translate-y-2 transition-all duration-300 shadow-lg hover:shadow-green-500/10">

                    <div class="w-16 h-16 rounded-2xl bg-green-500/20 flex items-center justify-center mb-6">

                        <i class="fa-solid fa-money-bill-wave text-green-400 text-2xl"></i>

                    </div>

                    <h2 class="text-2xl font-bold mb-3">
                        Loan Calculator
                    </h2>

                    <p class="text-slate-400 mb-6">
                        Estimate monthly loan repayment and interest.
                    </p>

                    <span class="text-green-400 font-semibold group-hover:translate-x-2 inline-block transition-all duration-300">
                        Open Calculator →
                    </span>

                </a>

                <!-- Grade Calculator -->
                <a href="calculators/grade.php"
                    class="group bg-slate-900 border border-slate-800 rounded-3xl p-7 hover:border-yellow-500 hover:-translate-y-2 transition-all duration-300 shadow-lg hover:shadow-yellow-500/10">

                    <div class="w-16 h-16 rounded-2xl bg-yellow-500/20 flex items-center justify-center mb-6">

                        <i class="fa-solid fa-graduation-cap text-yellow-400 text-2xl"></i>

                    </div>

                    <h2 class="text-2xl font-bold mb-3">
                        Grade Calculator
                    </h2>

                    <p class="text-slate-400 mb-6">
                        Compute grades and average scores easily.
                    </p>

                    <span class="text-yellow-400 font-semibold group-hover:translate-x-2 inline-block transition-all duration-300">
                        Open Calculator →
                    </span>

                </a>

                <!-- Age Calculator -->
                <a href="calculators/age.php"
                    class="group bg-slate-900 border border-slate-800 rounded-3xl p-7 hover:border-pink-500 hover:-translate-y-2 transition-all duration-300 shadow-lg hover:shadow-pink-500/10">

                    <div class="w-16 h-16 rounded-2xl bg-pink-500/20 flex items-center justify-center mb-6">

                        <i class="fa-solid fa-calendar-days text-pink-400 text-2xl"></i>

                    </div>

                    <h2 class="text-2xl font-bold mb-3">
                        Age Calculator
                    </h2>

                    <p class="text-slate-400 mb-6">
                        Calculate age accurately from date of birth.
                    </p>

                    <span class="text-pink-400 font-semibold group-hover:translate-x-2 inline-block transition-all duration-300">
                        Open Calculator →
                    </span>

                </a>

                <!-- CGPA Calculator -->
                <a href="calculators/cgpa.php"
                    class="group bg-slate-900 border border-slate-800 rounded-3xl p-7 hover:border-purple-500 hover:-translate-y-2 transition-all duration-300 shadow-lg hover:shadow-purple-500/10">

                    <div class="w-16 h-16 rounded-2xl bg-purple-500/20 flex items-center justify-center mb-6">

                        <i class="fa-solid fa-chart-line text-purple-400 text-2xl"></i>

                    </div>

                    <h2 class="text-2xl font-bold mb-3">
                        GPA / CGPA Calculator
                    </h2>

                    <p class="text-slate-400 mb-6">
                        Calculate semester GPA and cumulative CGPA.
                    </p>

                    <span class="text-purple-400 font-semibold group-hover:translate-x-2 inline-block transition-all duration-300">
                        Open Calculator →
                    </span>

                </a>

                <!-- Tax Calculator -->
                <a href="calculators/tax.php"
                    class="group bg-slate-900 border border-slate-800 rounded-3xl p-7 hover:border-red-500 hover:-translate-y-2 transition-all duration-300 shadow-lg hover:shadow-red-500/10">

                    <div class="w-16 h-16 rounded-2xl bg-red-500/20 flex items-center justify-center mb-6">

                        <i class="fa-solid fa-file-invoice-dollar text-red-400 text-2xl"></i>

                    </div>

                    <h2 class="text-2xl font-bold mb-3">
                        Tax Calculator
                    </h2>

                    <p class="text-slate-400 mb-6">
                        Estimate taxes based on salary and rates.
                    </p>

                    <span class="text-red-400 font-semibold group-hover:translate-x-2 inline-block transition-all duration-300">
                        Open Calculator →
                    </span>

                </a>

                <!-- Salary Calculator -->
                <a href="calculators/salary.php"
                    class="group bg-slate-900 border border-slate-800 rounded-3xl p-7 hover:border-cyan-500 hover:-translate-y-2 transition-all duration-300 shadow-lg hover:shadow-cyan-500/10">

                    <div class="w-16 h-16 rounded-2xl bg-cyan-500/20 flex items-center justify-center mb-6">

                        <i class="fa-solid fa-wallet text-cyan-400 text-2xl"></i>

                    </div>

                    <h2 class="text-2xl font-bold mb-3">
                        Salary Calculator
                    </h2>

                    <p class="text-slate-400 mb-6">
                        Calculate net salary after deductions.
                    </p>

                    <span class="text-cyan-400 font-semibold group-hover:translate-x-2 inline-block transition-all duration-300">
                        Open Calculator →
                    </span>

                </a>

                <!-- Currency Converter -->
                <a href="calculators/currency.php"
                    class="group bg-slate-900 border border-slate-800 rounded-3xl p-7 hover:border-orange-500 hover:-translate-y-2 transition-all duration-300 shadow-lg hover:shadow-orange-500/10">

                    <div class="w-16 h-16 rounded-2xl bg-orange-500/20 flex items-center justify-center mb-6">

                        <i class="fa-solid fa-dollar-sign text-orange-400 text-2xl"></i>

                    </div>

                    <h2 class="text-2xl font-bold mb-3">
                        Currency Converter
                    </h2>

                    <p class="text-slate-400 mb-6">
                        Convert currencies using exchange rates.
                    </p>

                    <span class="text-orange-400 font-semibold group-hover:translate-x-2 inline-block transition-all duration-300">
                        Open Calculator →
                    </span>

                </a>

                <!-- Electricity Calculator -->
                <a href="calculators/electricity.php"
                    class="group bg-slate-900 border border-slate-800 rounded-3xl p-7 hover:border-indigo-500 hover:-translate-y-2 transition-all duration-300 shadow-lg hover:shadow-indigo-500/10">

                    <div class="w-16 h-16 rounded-2xl bg-indigo-500/20 flex items-center justify-center mb-6">

                        <i class="fa-solid fa-bolt text-indigo-400 text-2xl"></i>

                    </div>

                    <h2 class="text-2xl font-bold mb-3">
                        Electricity Bill Calculator
                    </h2>

                    <p class="text-slate-400 mb-6">
                        Estimate electricity bill from energy usage.
                    </p>

                    <span class="text-indigo-400 font-semibold group-hover:translate-x-2 inline-block transition-all duration-300">
                        Open Calculator →
                    </span>

                </a>

                <!-- Tip Calculator -->
                <a href="calculators/tip.php"
                    class="group bg-slate-900 border border-slate-800 rounded-3xl p-7 hover:border-emerald-500 hover:-translate-y-2 transition-all duration-300 shadow-lg hover:shadow-emerald-500/10">

                    <div class="w-16 h-16 rounded-2xl bg-emerald-500/20 flex items-center justify-center mb-6">

                        <i class="fa-solid fa-hand-holding-dollar text-emerald-400 text-2xl"></i>

                    </div>

                    <h2 class="text-2xl font-bold mb-3">
                        Tip Calculator
                    </h2>

                    <p class="text-slate-400 mb-6">
                        Calculate restaurant tips and split bills.
                    </p>

                    <span class="text-emerald-400 font-semibold group-hover:translate-x-2 inline-block transition-all duration-300">
                        Open Calculator →
                    </span>

                </a>

            </div>

        </div>

    </section>

    <!-- Footer -->
    <footer class="border-t border-slate-800 mt-16">

        <div class="max-w-7xl mx-auto px-6 py-8 flex flex-col md:flex-row items-center justify-between gap-4">

            <p class="text-slate-400">
                Built with PHP & TailwindCSS
            </p>

            <p class="text-slate-500">
                © 2026 MultiCalc Suite
            </p>

        </div>

    </footer>

    <!-- JavaScript -->
    <script src="assets/js/app.js"></script>

</body>
</html>