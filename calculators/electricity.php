<?php

$bill = null;
$unitCost = null;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $units = trim($_POST["units"]);

  // Validation
  if (empty($units)) {
    $error = "Please enter electricity units consumed.";
  } elseif (!is_numeric($units)) {
    $error = "Units must be a valid number.";
  } elseif ($units < 0) {
    $error = "Units cannot be negative.";
  } else {


    if ($units <= 50) {
      $unitCost = 225;
    } elseif ($units <= 150) {
      $unitCost = 230;
    } elseif ($units <= 300) {
      $unitCost = 235;
    } else {
      $unitCost = 240;
    }

    $bill = $units * $unitCost;
  }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Electricity Bill Calculator</title>

  <!-- TailwindCSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Font Awesome -->
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="../assets/css/styles.css">

  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
  </style>

</head>

<body class="bg-slate-950 text-white min-h-screen">

  <!-- Navbar -->
  <nav class="border-b border-slate-800 bg-slate-900/70 backdrop-blur-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

      <a href="../index.php"
        class="text-2xl font-extrabold bg-gradient-to-r from-yellow-500 to-amber-400 bg-clip-text text-transparent">
        MultiCalc
      </a>

      <a href="../index.php"
        class="bg-yellow-600 hover:bg-yellow-700 transition-all duration-300 px-5 py-2 rounded-xl font-medium text-black">
        Back Home
      </a>

    </div>
  </nav>

  <!-- Main -->
  <section class="py-16 px-6">

    <div class="max-w-5xl mx-auto">

      <!-- Header -->
      <div class="text-center mb-12">

        <div class="w-24 h-24 rounded-3xl bg-yellow-500/20 flex items-center justify-center mx-auto mb-6">
          <i class="fa-solid fa-bolt text-yellow-400 text-4xl"></i>
        </div>

        <h1 class="text-5xl font-extrabold mb-4">
          Electricity Bill Calculator
        </h1>

        <p class="text-slate-400 text-lg">
          Estimate your electricity bill based on units consumed.
        </p>

      </div>

      <!-- Card -->
      <div class="bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl">

        <form method="POST" class="space-y-6">

          <!-- Units -->
          <div>

            <label class="block mb-3 text-sm font-medium text-slate-300">
              Units Consumed (kWh)
            </label>

            <input
              type="number"
              name="units"
              step="0.01"
              placeholder="Enter units consumed"
              value="<?php echo isset($_POST['units']) ? $_POST['units'] : ''; ?>"
              class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-4 px-4 outline-none focus:border-yellow-500 transition-all duration-300">

          </div>

          <!-- Button -->
          <button
            type="submit"
            class="w-full bg-gradient-to-r from-yellow-500 to-amber-400 hover:opacity-90 transition-all duration-300 py-4 rounded-2xl font-semibold text-lg text-black shadow-lg shadow-yellow-500/20">
            Calculate Bill
          </button>

        </form>

        <!-- Error -->
        <?php if ($error): ?>
          <div class="mt-6 bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-2xl">
            <?php echo $error; ?>
          </div>
        <?php endif; ?>

        <!-- Result -->
        <?php if ($bill !== null): ?>

          <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">

            <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6">
              <p class="text-slate-400 mb-2">Unit Rate</p>
              <h3 class="text-3xl font-extrabold text-yellow-400">
                ₦<?php echo number_format($unitCost, 2); ?> / kWh
              </h3>
            </div>

            <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6">
              <p class="text-slate-400 mb-2">Total Bill</p>
              <h3 class="text-4xl font-extrabold text-amber-400">
                ₦<?php echo number_format($bill, 2); ?>
              </h3>
            </div>

          </div>

          <!-- Breakdown -->
          <div class="mt-6 bg-slate-950 border border-slate-800 rounded-2xl p-6 text-slate-400">
            <p class="font-medium text-slate-300 mb-2">Billing System:</p>
            <ul class="space-y-1 text-sm">
              <li>0 - 50 units → ₦225 per unit</li>
              <li>51 - 150 units → ₦230 per unit</li>
              <li>151 - 300 units → ₦235 per unit</li>
              <li>Above 300 units → ₦240 per unit</li>
            </ul>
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