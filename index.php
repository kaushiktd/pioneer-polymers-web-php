<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bag Weight & Yield Calculator</title>
    <style>
        :root {
            --bg-color: #f4f6f8;
            --card-bg: #ffffff;
            --text-primary: #0496C7;
            --text-secondary: #02367B;
            --accent-color: #02367B;
            --accent-hover: #0496C7;
            --highlight-bg: #eff6ff;
            --error-color: #ef4444;
            --border-color: #e2e8f0;
            --radius: 12px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background-color: var(--bg-color);
            display: flex;
            justify-content: center;
            padding: 24px 16px;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 620px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .header-bar {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
        }

        .header-bar img {
            width: 50px;
            height: 50px;
            object-fit: contain;
            border-radius: 8px;
        }

        .header-title {
            font-size: 1.25rem;
            font-weight: 700;
        }

        .header-subtitle {
            font-size: 0.875rem;
        }

        .card {
            background: var(--card-bg);
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border: 1px solid var(--border-color);
            position: relative;
        }

        #resultsCard {
            padding-bottom: 0;
            margin-bottom: 0;
        }

        .card-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 700;
        }

        .clear-btn {
            background: none;
            border: none;
            color: var(--error-color);
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            display: none;
        }

        /* Segmented Shape Tabs */
        .tab-container {
            display: flex;
            background-color: #EAEAEA;
            border-radius: 8px;
            padding: 4px;
            margin-bottom: 16px;
            gap: 4px;
        }

        .tab-button {
            flex: 1;
            padding: 8px 12px;
            border: none;
            background: none;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-secondary);
            cursor: pointer;
            transition: background-color 0.2s, color 0.2s;
        }

        .tab-button.active {
            background-color: var(--accent-color);
            color: #ffffff;
        }

        /* Responsive Input Grid Container */
        .inputs-container {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .input-row {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .input-group {
            flex: 1 1 calc(50% - 6px);
            min-width: 140px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .input-group label {
            font-size: 0.825rem;
            color: var(--text-secondary);
            font-weight: 600;
            margin-bottom: 2px;
        }

        .input-group input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--text-secondary);
            border-radius: 8px;
            font-size: 1rem;
            color: var(--text-secondary);
            outline: none;
            transition: border-color 0.2s;
            height: 42px;
        }

        .input-group input:focus {
            border-color: var(--accent-color);
        }

        .calc-btn {
            width: 100%;
            height: 44px;
            background-color: var(--accent-color);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: background-color 0.2s, transform 0.1s;
        }

        .calc-btn:hover {
            background-color: var(--accent-hover);
        }

        .calc-btn:active {
            transform: scale(0.99);
        }

        .result-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            margin-bottom: 12px;
        }

        .result-item:last-child {
            border-bottom: none;
        }

        .result-label {
            font-size: 0.95rem;
        }

        .result-value {
            font-size: 1.1rem;
            font-weight: 700;
        }

        .highlight-row {
            margin-left: -20px;
            margin-right: -20px;
            margin-top: 12px;
            margin-bottom: 0;
            padding: 14px;
            background-color: var(--highlight-bg);
            border-top-left-radius: 0;
            border-top-right-radius: 0;
            border-bottom: none;
        }

        .highlight-row .result-label {
            font-weight: 700;
            color: var(--accent-color);
        }

        .highlight-subtext {
            font-size: 0.75rem;
            color: var(--text-secondary);
            margin-top: 2px;
        }

        .highlight-row .result-value {
            font-size: 1.35rem;
            color: var(--accent-color);
        }

        .empty-state {
            text-align: center;
            padding: 20px 0;
            font-size: 0.9rem;
        }

        /* Loading Overlay */
        .loading-overlay {
            position: absolute;
            inset: 0;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(2px);
            border-radius: var(--radius);
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            z-index: 10;
        }

        .loading-overlay.active {
            display: flex;
        }

        .spinner {
            width: 30px;
            height: 30px;
            border: 3px solid var(--border-color);
            border-top: 3px solid var(--accent-color);
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        .loading-text {
            font-size: 0.85rem;
            color: var(--text-secondary);
            font-weight: 600;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

<div class="container">

    <!-- Header Section -->
    <header class="header-bar">
        <img src="./logo.png" alt="Logo" onerror="this.style.display='none'">
        <div>
            <h1 class="header-title">Packaging Calculator</h1>
            <p class="header-subtitle">Bag Weight & Yield Calculator</p>
        </div>
    </header>

    <!-- Specifications Card -->
    <section class="card">
        <div class="card-header-row">
            <span class="card-title">Specifications</span>
            <button type="button" class="clear-btn" id="clearBtn" onclick="handleReset()">Clear</button>
        </div>

        <!-- Segmented Tab Selection -->
        <div class="tab-container">
            <button type="button" class="tab-button active" id="tabSquare" onclick="setShape('square')">Square Bag</button>
            <button type="button" class="tab-button" id="tabRectangle" onclick="setShape('rectangle')">Rectangle Bag</button>
        </div>

        <div class="inputs-container">
            <div class="input-row">
                <div class="input-group">
                    <label for="widthMm" id="widthLabel">Size (mm)</label>
                    <input
                        type="number"
                        step="any"
                        id="widthMm"
                        placeholder="e.g. 200"
                        onkeydown="handleKeyDown(event)"
                    />
                </div>

                <div class="input-group" id="lengthGroup" style="display: none;">
                    <label for="lengthMm">Length (mm)</label>
                    <input
                        type="number"
                        step="any"
                        id="lengthMm"
                        placeholder="e.g. 300"
                        onkeydown="handleKeyDown(event)"
                    />
                </div>

                <div class="input-group">
                    <label for="micron">Thickness (Micron)</label>
                    <input
                        type="number"
                        step="any"
                        id="micron"
                        placeholder="e.g. 0.03"
                        onkeydown="handleKeyDown(event)"
                    />
                </div>
            </div>

            <button type="button" class="calc-btn" onclick="executeCalculationWithLoader()">
                Calculate
            </button>
        </div>
    </section>

    <!-- Results Card -->
    <section class="card" id="resultsCard">
        <div class="loading-overlay" id="loadingOverlay">
            <div class="spinner"></div>
            <span class="loading-text">Calculating...</span>
        </div>

        <span class="card-title">Production Yield Outputs</span>
        <div id="resultsContainer"></div>
    </section>

</div>

<script>
    const CONSTANT_DENSITY = 2.82;
    let currentShape = 'square';

    // Dedicated independent states
    const shapeData = {
        square: {
            size: '',
            micron: ''
        },
        rectangle: {
            width: '',
            length: '',
            micron: ''
        }
    };

    const widthInput = document.getElementById('widthMm');
    const lengthInput = document.getElementById('lengthMm');
    const lengthGroup = document.getElementById('lengthGroup');
    const widthLabel = document.getElementById('widthLabel');
    const micronInput = document.getElementById('micron');
    const resultsContainer = document.getElementById('resultsContainer');
    const clearBtn = document.getElementById('clearBtn');
    const loadingOverlay = document.getElementById('loadingOverlay');
    const tabSquare = document.getElementById('tabSquare');
    const tabRectangle = document.getElementById('tabRectangle');

    function syncStateFromInputs() {
        if (currentShape === 'square') {
            shapeData.square.size = widthInput.value;
            shapeData.square.micron = micronInput.value;
        } else {
            shapeData.rectangle.width = widthInput.value;
            shapeData.rectangle.length = lengthInput.value;
            shapeData.rectangle.micron = micronInput.value;
        }
    }

    function setShape(shape) {
        // Save current tab's inputs before switching
        syncStateFromInputs();

        currentShape = shape;

        if (shape === 'square') {
            tabSquare.classList.add('active');
            tabRectangle.classList.remove('active');
            lengthGroup.style.display = 'none';
            widthLabel.textContent = 'Size (mm)';
            widthInput.placeholder = 'e.g. 200';

            // Populate square state
            widthInput.value = shapeData.square.size;
            micronInput.value = shapeData.square.micron;
        } else {
            tabRectangle.classList.add('active');
            tabSquare.classList.remove('active');
            lengthGroup.style.display = 'flex';
            widthLabel.textContent = 'Width (mm)';
            widthInput.placeholder = 'e.g. 250';

            // Populate rectangle state
            widthInput.value = shapeData.rectangle.width;
            lengthInput.value = shapeData.rectangle.length;
            micronInput.value = shapeData.rectangle.micron;
        }

        // Auto-focus first input on tab change
        setTimeout(() => {
            widthInput.focus();
        }, 50);

        checkClearButton();
        calculate();
    }

    function checkClearButton() {
        const isSquare = currentShape === 'square';
        const hasValues = isSquare
            ? widthInput.value.trim() !== '' || micronInput.value.trim() !== ''
            : widthInput.value.trim() !== '' || lengthInput.value.trim() !== '' || micronInput.value.trim() !== '';

        clearBtn.style.display = hasValues ? 'block' : 'none';
    }

    function calculate() {
        const isSquare = currentShape === 'square';
        const width = parseFloat(widthInput.value) || 0;
        const length = isSquare ? width : (parseFloat(lengthInput.value) || 0);
        const micron = parseFloat(micronInput.value) || 0;

        if (width <= 0 || length <= 0 || micron <= 0) {
            resultsContainer.innerHTML = '<div class="empty-state">Enter valid measurements above to view outputs.</div>';
            return;
        }

        // 1. Weight of 1 meter plastic (Width * Micron * 2.82)
        const exactWeightOfOneMeter = width * micron * CONSTANT_DENSITY;

        // 2. Bags yielded per 1 meter (1000 / Length)
        const exactPcsPerMeter = 1000 / length;

        // 3. Weight of 1 bag (1m Weight / Pcs per meter)
        const exactWeightPerBag = exactWeightOfOneMeter / exactPcsPerMeter;

        // 4. Bags per 1 kg (1000 / Weight per bag)
        const exactBagsPerKg = 1000 / exactWeightPerBag;

        resultsContainer.innerHTML = `
            <div class="result-item" style="margin-top: 12px;">
                <span class="result-label">Weight of 1m Plastic</span>
                <span class="result-value">${exactWeightOfOneMeter.toFixed(2)} g</span>
            </div>
            <div class="result-item">
                <span class="result-label">Bags from 1m Plastic</span>
                <span class="result-value">${Math.floor(exactPcsPerMeter)} pcs</span>
            </div>
            <div class="result-item">
                <span class="result-label">Weight of 1 Bag</span>
                <span class="result-value">${exactWeightPerBag.toFixed(2)} g</span>
            </div>
            <div class="result-item highlight-row">
                <div>
                    <div class="result-label">Total Bags in 1 kg</div>
                    <div class="highlight-subtext">Based on 1,000 grams</div>
                </div>
                <span class="result-value">${Math.floor(exactBagsPerKg).toLocaleString()} pcs</span>
            </div>
        `;
    }

    function executeCalculationWithLoader() {
        syncStateFromInputs();
        widthInput.blur();
        lengthInput.blur();
        micronInput.blur();

        loadingOverlay.classList.add('active');
        setTimeout(() => {
            calculate();
            loadingOverlay.classList.remove('active');
        }, 200);
    }

    function triggerCalculationOnBlur() {
        syncStateFromInputs();
        checkClearButton();

        const hasWidth = widthInput.value.trim() !== '';
        const hasLength = currentShape === 'square' || lengthInput.value.trim() !== '';
        const hasMicron = micronInput.value.trim() !== '';

        if (!hasWidth || !hasLength || !hasMicron) {
            calculate();
            return;
        }

        setTimeout(() => {
            const isAnyFocused = (
                document.activeElement === widthInput ||
                document.activeElement === lengthInput ||
                document.activeElement === micronInput
            );
            if (!isAnyFocused) {
                executeCalculationWithLoader();
            }
        }, 50);
    }

    function handleKeyDown(event) {
        if (event.key === 'Enter') {
            executeCalculationWithLoader();
        }
    }

    function handleReset() {
        if (currentShape === 'square') {
            shapeData.square.size = '';
            shapeData.square.micron = '';
            widthInput.value = '';
            micronInput.value = '';
        } else {
            shapeData.rectangle.width = '';
            shapeData.rectangle.length = '';
            shapeData.rectangle.micron = '';
            widthInput.value = '';
            lengthInput.value = '';
            micronInput.value = '';
        }
        checkClearButton();
        calculate();
    }

    function onInputChange() {
        syncStateFromInputs();
        checkClearButton();
    }

    widthInput.addEventListener('input', onInputChange);
    lengthInput.addEventListener('input', onInputChange);
    micronInput.addEventListener('input', onInputChange);

    widthInput.addEventListener('blur', triggerCalculationOnBlur);
    lengthInput.addEventListener('blur', triggerCalculationOnBlur);
    micronInput.addEventListener('blur', triggerCalculationOnBlur);

    // Initial check and render
    checkClearButton();
    calculate();
</script>

</body>
</html>
