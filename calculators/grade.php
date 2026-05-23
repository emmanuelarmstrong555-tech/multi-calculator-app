<?php

$average = null;
$grade = "";
$remark = "";
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $score1 = trim($_POST["score1"]);
    $score2 = trim($_POST["score2"]);
    $score3 = trim($_POST["score3"]);

    // Validation
    if(empty($score1) || empty($score2) || empty($score3)){

        $error = "Please fill in all fields.";

    }

    elseif(!is_numeric($score1) || !is_numeric($score2) || !is_numeric($score3)){

        $error = "Scores must be valid numbers.";

    }

    elseif(
        $score1 < 0 || $score1 > 100 ||
        $score2 < 0 || $score2 > 100 ||
        $score3 < 0 || $score3 > 100
    ){

        $error = "Scores must be between 0 and 100.";

    }

    else{

        // Average Score
        $average = ($score1 + $score2 + $score3) / 3;

        // Grade System
        if($average >= 70){

            $grade = "A";
            $remark = "Excellent";

        }

        elseif($average >= 60){

            $grade = "B";
            $remark = "Very Good";

        }

        elseif($average >= 50){

            $grade = "C";
            $remark = "Good";

        }

        elseif($average >= 45){

            $grade = "D";
            $remark = "Fair";

        }

        elseif($average >= 40){

            $grade = "E";
            $remark = "Pass";

        }

        else{

            $grade = "F";
            $remark = "Fail";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Grade Calculator</title>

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
                class="text-2xl font-extrabold bg-gradient-to-r from-yellow-400 to-orange-500 bg-clip-text text-transparent">

                MultiCalc

            </a>

            <!-- Back Button -->
            <a href="../index.php"
                class="bg-yellow-500 hover:bg-yellow-600 text-black transition-all duration-300 px-5 py-2 rounded-xl font-semibold">

                Back Home

            </a>

        </div>

    </nav>

    <!-- Main Section -->
    <section class="py-16 px-6">

        <div class="max-w-5xl mx-auto">

            <!-- Header -->
            <div class="text-center mb-12">

                <div class="w-24 h-24 rounded-3xl bg-yellow-500/20 flex items-center justify-center mx-auto mb-6">

                    <i class="fa-solid fa-graduation-cap text-yellow-400 text-4xl"></i>

                </div>

                <h1 class="text-5xl font-extrabold mb-4">

                    Grade Calculator

                </h1>

                <p class="text-slate-400 text-lg">

                    Calculate student average score, grade and performance remark.

                </p>

            </div>

            <!-- Calculator Card -->
            <div class="bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl">

                <form method="POST" class="space-y-6">

                    <!-- Subject 1 -->
                    <div>

                        <label class="block mb-3 text-sm font-medium text-slate-300">

                            Subject 1 Score

                        </label>

                        <div class="relative">

                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">

                                <i class="fa-solid fa-book"></i>

                            </span>

                            <input
                                type="number"
                                name="score1"
                                placeholder="Enter first subject score"
                                value="<?php echo isset($_POST['score1']) ? $_POST['score1'] : ''; ?>"
                                class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-4 pl-12 pr-4 outline-none focus:border-yellow-500 transition-all duration-300"
                            >

                        </div>

                    </div>

                    <!-- Subject 2 -->
                    <div>

                        <label class="block mb-3 text-sm font-medium text-slate-300">

                            Subject 2 Score

                        </label>

                        <div class="relative">

                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">

                                <i class="fa-solid fa-book-open"></i>

                            </span>

                            <input
                                type="number"
                                name="score2"
                                placeholder="Enter second subject score"
                                value="<?php echo isset($_POST['score2']) ? $_POST['score2'] : ''; ?>"
                                class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-4 pl-12 pr-4 outline-none focus:border-yellow-500 transition-all duration-300"
                            >

                        </div>

                    </div>

                    <!-- Subject 3 -->
                    <div>

                        <label class="block mb-3 text-sm font-medium text-slate-300">

                            Subject 3 Score

                        </label>

                        <div class="relative">

                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">

                                <i class="fa-solid fa-pencil"></i>

                            </span>

                            <input
                                type="number"
                                name="score3"
                                placeholder="Enter third subject score"
                                value="<?php echo isset($_POST['score3']) ? $_POST['score3'] : ''; ?>"
                                class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-4 pl-12 pr-4 outline-none focus:border-yellow-500 transition-all duration-300"
                            >

                        </div>

                    </div>

                    <!-- Button -->
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-yellow-400 to-orange-500 hover:opacity-90 transition-all duration-300 py-4 rounded-2xl font-semibold text-lg text-black shadow-lg shadow-yellow-500/20"
                    >

                        Calculate Grade

                    </button>

                </form>

                <!-- Error Message -->
                <?php if($error): ?>

                    <div class="mt-6 bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-2xl">

                        <?php echo $error; ?>

                    </div>

                <?php endif; ?>

                <!-- Results -->
                <?php if($average !== null): ?>

                    <div class="mt-8">

                        <h2 class="text-2xl font-bold mb-6">

                            Student Result

                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                            <!-- Average -->
                            <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6">

                                <p class="text-slate-400 mb-2">

                                    Average Score

                                </p>

                                <h3 class="text-4xl font-extrabold text-yellow-400">

                                    <?php echo number_format($average, 1); ?>

                                </h3>

                            </div>

                            <!-- Grade -->
                            <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6">

                                <p class="text-slate-400 mb-2">

                                    Grade

                                </p>

                                <h3 class="text-4xl font-extrabold text-orange-400">

                                    <?php echo $grade; ?>

                                </h3>

                            </div>

                            <!-- Remark -->
                            <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6">

                                <p class="text-slate-400 mb-2">

                                    Remark

                                </p>

                                <h3 class="text-3xl font-bold text-green-400">

                                    <?php echo $remark; ?>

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