<?php

$bmi = null;
$status = "";
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $weight = trim($_POST["weight"]);
    $height = trim($_POST["height"]);

    // Validation
    if(empty($weight) || empty($height)){

        $error = "Please fill in all fields.";

    }

    elseif(!is_numeric($weight) || !is_numeric($height)){

        $error = "Inputs must be valid numbers.";

    }

    elseif($weight <= 0 || $height <= 0){

        $error = "Values must be greater than zero.";

    }

    else{

        // Convert cm to meters
        $heightInMeters = $height / 100;

        // BMI Formula
        $bmi = $weight / ($heightInMeters * $heightInMeters);

        // BMI Status
        if($bmi < 18.5){

            $status = "Underweight";

        }

        elseif($bmi < 25){

            $status = "Normal Weight";

        }

        elseif($bmi < 30){

            $status = "Overweight";

        }

        else{

            $status = "Obese";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BMI Calculator</title>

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
                class="text-2xl font-extrabold bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">

                MultiCalc

            </a>

            <!-- Back Button -->
            <a href="../index.php"
                class="bg-blue-600 hover:bg-blue-700 transition-all duration-300 px-5 py-2 rounded-xl font-medium">

                Back Home

            </a>

        </div>

    </nav>

    <!-- Main Section -->
    <section class="py-16 px-6">

        <div class="max-w-4xl mx-auto">

            <!-- Page Header -->
            <div class="text-center mb-12">

                <div class="w-24 h-24 rounded-3xl bg-blue-500/20 flex items-center justify-center mx-auto mb-6">

                    <i class="fa-solid fa-heart-pulse text-blue-400 text-4xl"></i>

                </div>

                <h1 class="text-5xl font-extrabold mb-4">

                    BMI Calculator

                </h1>

                <p class="text-slate-400 text-lg">

                    Calculate your Body Mass Index quickly and accurately.

                </p>

            </div>

            <!-- Calculator Card -->
            <div class="bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl">

                <form method="POST" class="space-y-6">

                    <!-- Weight -->
                    <div>

                        <label class="block mb-3 text-sm font-medium text-slate-300">

                            Weight (KG)

                        </label>

                        <div class="relative">

                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">

                                <i class="fa-solid fa-weight-scale"></i>

                            </span>

                            <input
                                type="number"
                                step="0.1"
                                name="weight"
                                placeholder="Enter your weight"
                                value="<?php echo isset($_POST['weight']) ? $_POST['weight'] : ''; ?>"
                                class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-4 pl-12 pr-4 outline-none focus:border-blue-500 transition-all duration-300"
                            >

                        </div>

                    </div>

                    <!-- Height -->
                    <div>

                        <label class="block mb-3 text-sm font-medium text-slate-300">

                            Height (CM)

                        </label>

                        <div class="relative">

                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">

                                <i class="fa-solid fa-ruler-vertical"></i>

                            </span>

                            <input
                                type="number"
                                step="0.1"
                                name="height"
                                placeholder="Enter your height"
                                value="<?php echo isset($_POST['height']) ? $_POST['height'] : ''; ?>"
                                class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-4 pl-12 pr-4 outline-none focus:border-blue-500 transition-all duration-300"
                            >

                        </div>

                    </div>

                    <!-- Button -->
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-blue-500 to-purple-600 hover:opacity-90 transition-all duration-300 py-4 rounded-2xl font-semibold text-lg shadow-lg shadow-blue-500/20"
                    >

                        Calculate BMI

                    </button>

                </form>

                <!-- Error Message -->
                <?php if($error): ?>

                    <div class="mt-6 bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-2xl">

                        <?php echo $error; ?>

                    </div>

                <?php endif; ?>

                <!-- Result -->
                <?php if($bmi): ?>

                    <div class="mt-8 bg-slate-950 border border-slate-800 rounded-3xl p-8">

                        <h2 class="text-2xl font-bold mb-6">

                            Your Result

                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <!-- BMI Score -->
                            <div class="bg-slate-900 rounded-2xl p-6 border border-slate-800">

                                <p class="text-slate-400 mb-2">

                                    BMI Score

                                </p>

                                <h3 class="text-5xl font-extrabold text-blue-400">

                                    <?php echo number_format($bmi, 1); ?>

                                </h3>

                            </div>

                            <!-- Status -->
                            <div class="bg-slate-900 rounded-2xl p-6 border border-slate-800">

                                <p class="text-slate-400 mb-2">

                                    Health Status

                                </p>

                                <h3 class="text-3xl font-bold text-purple-400">

                                    <?php echo $status; ?>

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