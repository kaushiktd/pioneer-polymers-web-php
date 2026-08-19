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

        .input-row {
            display: flex;
            gap: 12px;
            align-items: flex-end;
        }

        @media (max-width: 520px) {
            .input-row {
                flex-direction: column;
                align-items: stretch;
            }
        }

        .input-group {
            flex: 1;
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
            height: 42px;
            padding: 0 18px;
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
            white-space: nowrap;
            transition: background-color 0.2s, transform 0.1s;
        }

        .calc-btn:hover {
            background-color: var(--accent-hover);
        }

        .calc-btn:active {
            transform: scale(0.98);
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

        <div class="input-row">
            <div class="input-group">
                <label for="lengthMm">Length / Width (mm)</label>
                <input
                    type="number"
                    step="any"
                    id="lengthMm"
                    placeholder="e.g. 200"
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
    const lengthInput = document.getElementById('lengthMm');
    const micronInput = document.getElementById('micron');
    const resultsContainer = document.getElementById('resultsContainer');
    const clearBtn = document.getElementById('clearBtn');
    const loadingOverlay = document.getElementById('loadingOverlay');

    function checkClearButton() {
        if (lengthInput.value !== '' || micronInput.value !== '') {
            clearBtn.style.display = 'block';
        } else {
            clearBtn.style.display = 'none';
        }
    }

    function calculate() {
        const length = parseFloat(lengthInput.value) || 0;
        const micron = parseFloat(micronInput.value) || 0;

        if (length <= 0 || micron <= 0) {
            resultsContainer.innerHTML = '<div class="empty-state">Enter valid measurements above to view outputs.</div>';
            return;
        }

        const roundedWeightOfOneMeter = Math.round(length * micron * CONSTANT_DENSITY);
        const roundedPcsPerMeter = Math.round(1000 / length);
        const roundedWeightPerBag = roundedPcsPerMeter > 0
            ? Math.round((roundedWeightOfOneMeter / roundedPcsPerMeter) * 10) / 10
            : 0;
        const roundedBagsPerKg = roundedWeightPerBag > 0
            ? Math.round(1000 / roundedWeightPerBag)
            : 0;

        resultsContainer.innerHTML = `
            <div class="result-item" style="margin-top: 12px;">
                <span class="result-label">Weight of 1m Plastic</span>
                <span class="result-value">${roundedWeightOfOneMeter} g</span>
            </div>
            <div class="result-item">
                <span class="result-label">Bags from 1m Plastic</span>
                <span class="result-value">${roundedPcsPerMeter} pcs</span>
            </div>
            <div class="result-item">
                <span class="result-label">Weight of 1 Bag</span>
                <span class="result-value">${roundedWeightPerBag} g</span>
            </div>
            <div class="result-item highlight-row">
                <div>
                    <div class="result-label">Total Bags in 1 kg</div>
                    <div class="highlight-subtext">Based on 1,000 grams</div>
                </div>
                <span class="result-value">${roundedBagsPerKg.toLocaleString()} pcs</span>
            </div>
        `;
    }

    function executeCalculationWithLoader() {
        // Dismiss mobile soft keyboard
        lengthInput.blur();
        micronInput.blur();

        loadingOverlay.classList.add('active');
        setTimeout(() => {
            calculate();
            loadingOverlay.classList.remove('active');
        }, 300);
    }

    function triggerCalculationOnBlur() {
        checkClearButton();

        const hasLength = lengthInput.value.trim() !== '';
        const hasMicron = micronInput.value.trim() !== '';

        if (!hasLength || !hasMicron) {
            calculate();
            return;
        }

        // Slight delay to check if focus transferred between inputs
        setTimeout(() => {
            const isAnyFocused = (document.activeElement === lengthInput || document.activeElement === micronInput);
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
        lengthInput.value = '';
        micronInput.value = '';
        checkClearButton();
        calculate();
    }

    lengthInput.addEventListener('input', checkClearButton);
    micronInput.addEventListener('input', checkClearButton);

    lengthInput.addEventListener('blur', triggerCalculationOnBlur);
    micronInput.addEventListener('blur', triggerCalculationOnBlur);

    // Initial check and render
    checkClearButton();
    calculate();
</script>

</body>
</html>
