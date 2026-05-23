<?php

$years = null;
$months = null;
$days = null;
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $dob = $_POST["dob"];

    // Validation
    if(empty($dob)){

        $error = "Please select your date of birth.";

    }

    else{

        $birthDate = new DateTime($dob);
        $currentDate = new DateTime();

        // Prevent future dates
        if($birthDate > $currentDate){

            $error = "Date of birth cannot be in the future.";

        }

        else{

            $ageDifference = $currentDate->diff($birthDate);

            $years = $ageDifference->y;
            $months = $ageDifference->m;
            $days = $ageDifference->d;

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Age Calculator</title>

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
                class="text-2xl font-extrabold bg-gradient-to-r from-pink-400 to-rose-500 bg-clip-text text-transparent">

                MultiCalc

            </a>

            <!-- Back Button -->
            <a href="../index.php"
                class="bg-pink-500 hover:bg-pink-600 transition-all duration-300 px-5 py-2 rounded-xl font-medium">

                Back Home

            </a>

        </div>

    </nav>

    <!-- Main Section -->
    <section class="py-16 px-6">

        <div class="max-w-4xl mx-auto">

            <!-- Header -->
            <div class="text-center mb-12">

                <div class="w-24 h-24 rounded-3xl bg-pink-500/20 flex items-center justify-center mx-auto mb-6">

                    <i class="fa-solid fa-calendar-days text-pink-400 text-4xl"></i>

                </div>

                <h1 class="text-5xl font-extrabold mb-4">

                    Age Calculator

                </h1>

                <p class="text-slate-400 text-lg">

                    Calculate your exact age using your date of birth.

                </p>

            </div>

            <!-- Card -->
            <div class="bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl">

                <form method="POST" class="space-y-6">

                    <!-- Date Input -->
                    <div>

                        <label class="block mb-3 text-sm font-medium text-slate-300">

                            Select Your Date of Birth

                        </label>

                        <div class="relative">

                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">

                                <i class="fa-solid fa-cake-candles"></i>

                            </span>

                            <input
                                type="date"
                                name="dob"
                                value="<?php echo isset($_POST['dob']) ? $_POST['dob'] : ''; ?>"
                                class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-4 pl-12 pr-4 outline-none focus:border-pink-500 transition-all duration-300"
                            >

                        </div>

                    </div>

                    <!-- Button -->
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-pink-500 to-rose-600 hover:opacity-90 transition-all duration-300 py-4 rounded-2xl font-semibold text-lg shadow-lg shadow-pink-500/20"
                    >

                        Calculate Age

                    </button>

                </form>

                <!-- Error Message -->
                <?php if($error): ?>

                    <div class="mt-6 bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-2xl">

                        <?php echo $error; ?>

                    </div>

                <?php endif; ?>

                <!-- Results -->
                <?php if($years !== null): ?>

                    <div class="mt-8">

                        <h2 class="text-2xl font-bold mb-6">

                            Your Age

                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                            <!-- Years -->
                            <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 text-center">

                                <p class="text-slate-400 mb-2">

                                    Years

                                </p>

                                <h3 class="text-5xl font-extrabold text-pink-400">

                                    <?php echo $years; ?>

                                </h3>

                            </div>

                            <!-- Months -->
                            <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 text-center">

                                <p class="text-slate-400 mb-2">

                                    Months

                                </p>

                                <h3 class="text-5xl font-extrabold text-rose-400">

                                    <?php echo $months; ?>

                                </h3>

                            </div>

                            <!-- Days -->
                            <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 text-center">

                                <p class="text-slate-400 mb-2">

                                    Days

                                </p>

                                <h3 class="text-5xl font-extrabold text-purple-400">

                                    <?php echo $days; ?>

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