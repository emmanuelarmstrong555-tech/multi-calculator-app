<?php

$cgpa = null;
$gradeClass = "";
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $course1 = trim($_POST["course1"]);
    $course2 = trim($_POST["course2"]);
    $course3 = trim($_POST["course3"]);
    $course4 = trim($_POST["course4"]);

    // Validation
    if(
        empty($course1) || empty($course2) ||
        empty($course3) || empty($course4)
    ){
        $error = "Please fill in all course grades.";
    }

    elseif(
        !is_numeric($course1) || !is_numeric($course2) ||
        !is_numeric($course3) || !is_numeric($course4)
    ){
        $error = "All inputs must be valid numbers.";
    }

    elseif(
        $course1 < 0 || $course1 > 100 ||
        $course2 < 0 || $course2 > 100 ||
        $course3 < 0 || $course3 > 100 ||
        $course4 < 0 || $course4 > 100
    ){
        $error = "Grades must be between 0 and 100.";
    }

    else{

        // Convert percentage to 5.0 scale (simple academic model)
        function toGradePoint($score){

            if($score >= 70) return 5.0;
            elseif($score >= 60) return 4.0;
            elseif($score >= 50) return 3.0;
            elseif($score >= 45) return 2.0;
            elseif($score >= 40) return 1.0;
            else return 0.0;

        }

        $g1 = toGradePoint($course1);
        $g2 = toGradePoint($course2);
        $g3 = toGradePoint($course3);
        $g4 = toGradePoint($course4);

        $cgpa = ($g1 + $g2 + $g3 + $g4) / 4;

        // Classification
        if($cgpa >= 4.5){
            $gradeClass = "First Class";
        }
        elseif($cgpa >= 3.5){
            $gradeClass = "Second Class Upper";
        }
        elseif($cgpa >= 2.5){
            $gradeClass = "Second Class Lower";
        }
        elseif($cgpa >= 1.5){
            $gradeClass = "Third Class";
        }
        else{
            $gradeClass = "Fail";
        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CGPA Calculator</title>

    <!-- Tailwind -->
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
           class="text-2xl font-extrabold bg-gradient-to-r from-purple-400 to-indigo-500 bg-clip-text text-transparent">
            MultiCalc
        </a>

        <a href="../index.php"
           class="bg-purple-600 hover:bg-purple-700 transition-all duration-300 px-5 py-2 rounded-xl font-medium">
            Back Home
        </a>

    </div>
</nav>

<!-- Main -->
<section class="py-16 px-6">

<div class="max-w-5xl mx-auto">

    <!-- Header -->
    <div class="text-center mb-12">

        <div class="w-24 h-24 rounded-3xl bg-purple-500/20 flex items-center justify-center mx-auto mb-6">
            <i class="fa-solid fa-chart-line text-purple-400 text-4xl"></i>
        </div>

        <h1 class="text-5xl font-extrabold mb-4">CGPA Calculator</h1>

        <p class="text-slate-400 text-lg">
            Convert your course scores into GPA and CGPA classification.
        </p>

    </div>

    <!-- Card -->
    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl">

        <form method="POST" class="space-y-6">

            <!-- Inputs -->
            <?php
                $courses = [
                    "Course 1 Score",
                    "Course 2 Score",
                    "Course 3 Score",
                    "Course 4 Score"
                ];
            ?>

            <?php for($i = 1; $i <= 4; $i++): ?>

                <div>

                    <label class="block mb-3 text-sm font-medium text-slate-300">
                        <?php echo $courses[$i - 1]; ?>
                    </label>

                    <input
                        type="number"
                        name="course<?php echo $i; ?>"
                        value="<?php echo isset($_POST["course$i"]) ? $_POST["course$i"] : ''; ?>"
                        placeholder="Enter score"
                        class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-4 px-4 outline-none focus:border-purple-500 transition-all duration-300"
                    >

                </div>

            <?php endfor; ?>

            <!-- Button -->
            <button
                type="submit"
                class="w-full bg-gradient-to-r from-purple-500 to-indigo-600 hover:opacity-90 transition-all duration-300 py-4 rounded-2xl font-semibold text-lg shadow-lg shadow-purple-500/20"
            >
                Calculate CGPA
            </button>

        </form>

        <!-- Error -->
        <?php if($error): ?>
            <div class="mt-6 bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-2xl">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <!-- Result -->
        <?php if($cgpa !== null): ?>

            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6">
                    <p class="text-slate-400 mb-2">CGPA</p>
                    <h3 class="text-5xl font-extrabold text-purple-400">
                        <?php echo number_format($cgpa, 2); ?>
                    </h3>
                </div>

                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6">
                    <p class="text-slate-400 mb-2">Classification</p>
                    <h3 class="text-2xl font-bold text-indigo-400">
                        <?php echo $gradeClass; ?>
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