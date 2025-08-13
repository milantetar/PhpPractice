<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Circle Calculator</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .result-card {
            transition: all 0.3s ease;
        }
        .result-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        .circle-animation {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
<div class="container mx-auto px-4 py-12">
    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-indigo-700 mb-2">Circle Calculator</h1>
            <p class="text-lg text-gray-600">Calculate circumference, area and volume of a circle</p>
        </div>

        <!-- Calculator Form -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-12">
            <form id="circleForm" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Radius Input -->
                    <div class="space-y-2">
                        <label for="radius" class="block text-sm font-medium text-gray-700">Radius</label>
                        <div class="relative rounded-md shadow-sm">
                            <input type="text" id="radius" name="radius" min="0" step="0.01"
                                   class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-3 pr-12 py-3 sm:text-sm border-gray-300 rounded-md border"
                                   placeholder="Enter radius" value="<?php echo isset($_POST['radius']) ? htmlspecialchars($_POST['radius']) : ''; ?>">
                            <div class="absolute inset-y-0 right-0 flex items-center">
                                <select id="unit" name="unit" class="focus:ring-indigo-500 focus:border-indigo-500 h-full py-0 pl-2 pr-7 border-transparent bg-transparent text-gray-500 sm:text-sm rounded-r-md">
                                    <option value="cm" <?php echo (isset($_POST['unit']) && $_POST['unit'] == 'cm') ? 'selected' : ''; ?>>cm</option>
                                    <option value="mm" <?php echo (isset($_POST['unit']) && $_POST['unit'] == 'mm') ? 'selected' : ''; ?>>mm</option>
                                    <option value="m" <?php echo (isset($_POST['unit']) && $_POST['unit'] == 'm') ? 'selected' : ''; ?>>m</option>
                                    <option value="km" <?php echo (isset($_POST['unit']) && $_POST['unit'] == 'km') ? 'selected' : ''; ?>>km</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Visual Circle -->
                    <div class="flex items-center justify-center">
                        <div id="circleVisual" class="w-32 h-32 rounded-full bg-indigo-100 border-4 border-indigo-300 flex items-center justify-center circle-animation">
                            <span id="radiusDisplay" class="text-indigo-700 font-bold">r = 0 cm</span>
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                        <i class="fas fa-calculator mr-2"></i> Calculate
                    </button>
                </div>
            </form>
        </div>

        <!-- Results Section -->
        <?php
        $circumference = '0';
        $area = '0';
        $volume = '0';
        $unit = 'cm';
        $resultsClass = 'hidden';

        if (isset($_POST['radius']) && isset($_POST['unit']) && is_numeric($_POST['radius']) && $_POST['radius'] >= 0) {
            $radius = floatval($_POST['radius']);
            $unit = htmlspecialchars($_POST['unit']);

            $circumference = round(2 * pi() * $radius, 2);
            $area = round(pi() * pow($radius, 2), 2);
            $volume = round((4/3) * pi() * pow($radius, 3), 2);

            $resultsClass = '';
        }
        ?>
        <div id="results" class="<?php echo $resultsClass; ?>">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6">Results</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Circumference -->
                <div class="result-card bg-white p-6 rounded-xl shadow-md border-l-4 border-blue-500">
                    <div class="flex items-center mb-3">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                            <i class="fas fa-circle-notch text-xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-800">Circumference</h3>
                    </div>
                    <div class="pl-16">
                        <p id="circumferenceResult" class="text-2xl font-bold text-blue-600"><?php echo $circumference . ' ' . $unit; ?></p>
                        <p class="text-sm text-gray-500 mt-1">2 × π × radius</p>
                    </div>
                </div>

                <!-- Area -->
                <div class="result-card bg-white p-6 rounded-xl shadow-md border-l-4 border-green-500">
                    <div class="flex items-center mb-3">
                        <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                            <i class="fas fa-circle text-xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-800">Area</h3>
                    </div>
                    <div class="pl-16">
                        <p id="areaResult" class="text-2xl font-bold text-green-600"><?php echo $area . ' ' . $unit; ?><sup>2</sup></p>
                        <p class="text-sm text-gray-500 mt-1">π × radius²</p>
                    </div>
                </div>

                <!-- Volume -->
                <div class="result-card bg-white p-6 rounded-xl shadow-md border-l-4 border-purple-500">
                    <div class="flex items-center mb-3">
                        <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                            <i class="fas fa-globe text-xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-800">Volume</h3>
                    </div>
                    <div class="pl-16">
                        <p id="volumeResult" class="text-2xl font-bold text-purple-600"><?php echo $volume . ' ' . $unit; ?><sup>3</sup></p>
                        <p class="text-sm text-gray-500 mt-1">4/3 × π × radius³</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // JS only handles visualization, no calculations
    document.getElementById('radius').addEventListener('input', function() {
        const radius = parseFloat(this.value);
        const unit = document.getElementById('unit').value;

        if (!isNaN(radius) && radius >= 0) {
            document.getElementById('radiusDisplay').textContent = `r = ${radius} ${unit}`;

            // Update visual circle size
            const circleSize = Math.min(200, 32 + radius * 5);
            document.getElementById('circleVisual').style.width = `${circleSize}px`;
            document.getElementById('circleVisual').style.height = `${circleSize}px`;
        }
    });

    // Update unit display when unit changes
    document.getElementById('unit').addEventListener('change', function() {
        const radius = parseFloat(document.getElementById('radius').value);
        const unit = this.value;

        if (!isNaN(radius) && radius >= 0) {
            document.getElementById('radiusDisplay').textContent = `r = ${radius} ${unit}`;
        }
    });

    // On page load, trigger visualization update if values are present (after POST)
    window.addEventListener('load', function() {
        const radiusInput = document.getElementById('radius');
        if (radiusInput.value) {
            const inputEvent = new Event('input');
            radiusInput.dispatchEvent(inputEvent);
        }
        // Scroll to results if shown
        const results = document.getElementById('results');
        if (!results.classList.contains('hidden')) {
            results.scrollIntoView({ behavior: 'smooth' });
        }
    });
</script>
</body>
</html>
<?php

if(isset($_POST['radius'])&& isset($_POST['unit'])){
    //variable declaration
    $radius = $_POST['radius'];
    $unit = $_POST['unit'];
    $circumference = null;
    $area = null;
    $volume = null;

    //circumference declaration
    $circumference = $radius * 2 * pi();
    $circumference =round($circumference,2);

    //Area declaration
    $area = pow ($radius,2) * pi();
    $area =round($area,2);

    //volume declaration
    $volume = 4/3 * pi() * pow ($radius,3);

}