<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Food - Calorie Tracker</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root {
            --bg-primary: #f8fafc;
            --bg-secondary: #ffffff;
            --bg-tertiary: #f1f5f9;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --border-color: #e5e7eb;
            --accent-color: #3b82f6;
            --accent-hover: #2563eb;
            --success-color: #10b981;
            --success-bg: #d1fae5;
            --error-color: #ef4444;
            --error-bg: #fee2e2;
            --shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        [data-theme="dark"] {
            --bg-primary: #0f172a;
            --bg-secondary: #1e293b;
            --bg-tertiary: #334155;
            --text-primary: #f1f5f9;
            --text-secondary: #cbd5e1;
            --text-muted: #64748b;
            --border-color: #475569;
            --accent-color: #60a5fa;
            --accent-hover: #3b82f6;
            --success-color: #34d399;
            --success-bg: #064e3b;
            --error-color: #f87171;
            --error-bg: #7f1d1d;
            --shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
            --shadow-lg: 0 4px 12px rgba(0, 0, 0, 0.4);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            line-height: 1.6;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .container {
            max-width: 480px;
            margin: 0 auto;
            padding: 1rem;
        }

        .header {
            background: var(--bg-secondary);
            padding: 1.5rem 1rem;
            border-radius: 0.75rem;
            box-shadow: var(--shadow);
            margin-bottom: 1rem;
        }

        .header h1 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .header p {
            color: var(--text-secondary);
            font-size: 0.875rem;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .back-btn {
            background: var(--bg-tertiary);
            color: var(--text-primary);
            border: none;
            padding: 0.5rem;
            border-radius: 0.5rem;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            transition: background-color 0.2s;
        }

        .back-btn:hover {
            background: var(--border-color);
        }

        .form-container {
            background: var(--bg-secondary);
            padding: 1.5rem;
            border-radius: 0.75rem;
            box-shadow: var(--shadow);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }

        .form-group input {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid var(--border-color);
            border-radius: 0.5rem;
            font-size: 1rem;
            transition: border-color 0.2s;
            background: var(--bg-secondary);
            color: var(--text-primary);
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-group input[type="number"] {
            -moz-appearance: textfield;
        }

        .form-group input[type="number"]::-webkit-outer-spin-button,
        .form-group input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .required {
            color: var(--error-color);
        }

        .optional-section {
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-color);
        }

        .optional-toggle {
            background: none;
            border: none;
            color: var(--accent-color);
            font-size: 0.875rem;
            cursor: pointer;
            text-decoration: underline;
            margin-bottom: 1rem;
        }

        .optional-fields {
            display: none;
        }

        .optional-fields.show {
            display: block;
        }

        .btn {
            width: 100%;
            padding: 0.875rem;
            border: none;
            border-radius: 0.5rem;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-primary {
            background: var(--accent-color);
            color: white;
        }

        .btn-primary:hover {
            background: var(--accent-hover);
        }

        .btn-secondary {
            background: var(--bg-tertiary);
            color: var(--text-primary);
            margin-top: 0.5rem;
        }

        .btn-secondary:hover {
            background: var(--border-color);
        }

        .success-message {
            background: var(--success-bg);
            color: var(--success-color);
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.875rem;
        }

        .error-message {
            background: var(--error-bg);
            color: var(--error-color);
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.875rem;
        }

        .calories-display {
            background: var(--bg-tertiary);
            color: var(--text-primary);
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-top: 0.5rem;
            font-size: 0.875rem;
            text-align: center;
        }

        .energy-input-group {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .energy-field {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .energy-field input {
            padding: 0.75rem;
            border: 2px solid var(--border-color);
            border-radius: 0.5rem;
            font-size: 1rem;
            background: var(--bg-secondary);
            color: var(--text-primary);
            transition: border-color 0.2s;
        }

        .energy-field input:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .energy-field label {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-bottom: 0.25rem;
            font-weight: 500;
        }

        .energy-separator {
            display: flex;
            align-items: center;
            color: var(--text-muted);
            font-size: 1.5rem;
            font-weight: 300;
            margin: 0 0.5rem;
        }

        .field-hint {
            font-size: 0.875rem;
            color: var(--text-muted);
            margin-top: 0.5rem;
            font-style: italic;
        }

        .food-details-row {
            display: flex;
            gap: 1rem;
            align-items: end;
        }

        .food-field {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .food-field:first-child {
            flex: 0 0 60px; /* Number field - just wide enough for 3 numbers */
        }

        .food-field:nth-child(2) {
            flex: 0 0 120px; /* Unit field - medium width */
        }

        .food-field:last-child {
            flex: 1; /* Food name - takes remaining space */
        }

        .food-field label {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-bottom: 0.25rem;
            font-weight: 500;
        }

        .food-field input {
            padding: 0.75rem;
            border: 2px solid var(--border-color);
            border-radius: 0.5rem;
            font-size: 1rem;
            background: var(--bg-secondary);
            color: var(--text-primary);
            transition: border-color 0.2s;
        }

        .food-field input:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .combobox-container {
            position: relative;
            width: 100%;
        }

        .combobox-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: var(--bg-secondary);
            border: 2px solid var(--border-color);
            border-top: none;
            border-radius: 0 0 0.5rem 0.5rem;
            max-height: 200px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
            box-shadow: var(--shadow-lg);
            scrollbar-width: thin;
            scrollbar-color: var(--text-muted) transparent;
        }

        .combobox-dropdown::-webkit-scrollbar {
            width: 6px;
        }

        .combobox-dropdown::-webkit-scrollbar-track {
            background: transparent;
        }

        .combobox-dropdown::-webkit-scrollbar-thumb {
            background: var(--text-muted);
            border-radius: 3px;
            transition: background-color 0.2s;
        }

        .combobox-dropdown::-webkit-scrollbar-thumb:hover {
            background: var(--text-secondary);
        }

        .combobox-dropdown::-webkit-scrollbar-corner {
            background: transparent;
        }

        .combobox-dropdown.show {
            display: block;
        }

        .combobox-option {
            padding: 0.75rem;
            cursor: pointer;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-primary);
            transition: background-color 0.2s;
        }

        .combobox-option:last-child {
            border-bottom: none;
        }

        .combobox-option:hover,
        .combobox-option.highlighted {
            background-color: var(--bg-tertiary);
        }

        .combobox-option.selected {
            background-color: var(--accent-color);
            color: white;
        }

        .input-with-clear {
            position: relative;
            width: 100%;
        }

        .clear-btn {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 1rem;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.2s;
            z-index: 10;
        }

        .clear-btn:hover {
            background: var(--bg-tertiary);
            color: var(--text-primary);
        }

        .combobox-container .clear-btn {
            right: 8px;
        }

        .macros-row {
            display: flex;
            gap: 1rem;
        }

        .macro-field {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .macro-field label {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-bottom: 0.25rem;
            font-weight: 500;
        }

        @media (min-width: 640px) {
            .container {
                max-width: 600px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>Add Food</h1>
                <p>Quickly add a new food item to your database</p>
            </div>
            <a href="{{ route('foods.daily', ['date' => $date]) }}" class="back-btn">
                ← Back
            </a>
        </div>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="error-message">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-container">
            <form action="{{ route('foods.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label>Food Details <span class="required">*</span></label>
                    <div class="food-details-row">
                        <div class="food-field">
                            <label for="unit_number">Number</label>
                            <input type="number" id="unit_number" name="unit_number" value="{{ old('unit_number', 1) }}" step="0.01" min="0.01" placeholder="1" required>
                        </div>
                        <div class="food-field">
                            <label for="unit_type">Unit</label>
                            <div class="combobox-container">
                                <input type="text" id="unit_type" name="unit_type" value="{{ old('unit_type') }}" placeholder="bottle, slice, grams" required autocomplete="off">
                                <button type="button" class="clear-btn" onclick="clearField('unit_type')" title="Clear field">✕</button>
                                <div class="combobox-dropdown" id="unit-dropdown"></div>
                            </div>
                        </div>
                        <div class="food-field">
                            <label for="name">Food Name</label>
                            <div class="input-with-clear">
                                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Pepsi, bread, chicken" required autofocus>
                                <button type="button" class="clear-btn" onclick="clearField('name')" title="Clear field">✕</button>
                            </div>
                        </div>
                    </div>
                    <div class="field-hint">Example: 1 bottle of Pepsi</div>
                </div>

                <div class="form-group">
                    <label>Energy <span class="required">*</span></label>
                    <div class="energy-input-group">
                        <div class="energy-field">
                            <label for="calories_value">Calories</label>
                            <div class="input-with-clear">
                                <input type="number" id="calories_value" name="calories_value" value="{{ old('calories_value') }}" min="0.1" step="0.1" placeholder="0">
                                <button type="button" class="clear-btn" onclick="clearField('calories_value')" title="Clear field">✕</button>
                            </div>
                        </div>
                        <div class="energy-separator">|</div>
                        <div class="energy-field">
                            <label for="kilojoules_value">Kilojoules</label>
                            <div class="input-with-clear">
                                <input type="number" id="kilojoules_value" name="kilojoules_value" value="{{ old('kilojoules_value') }}" min="0.1" step="0.1" placeholder="0">
                                <button type="button" class="clear-btn" onclick="clearField('kilojoules_value')" title="Clear field">✕</button>
                            </div>
                        </div>
                    </div>
                    <!-- Hidden field to store the final kilojoules value for database -->
                    <input type="hidden" id="energy_value" name="energy_value" value="{{ old('energy_value') }}">
                    <input type="hidden" id="energy_unit" name="energy_unit" value="kilojoules">
                </div>

                <div class="optional-section">
                    <button type="button" class="optional-toggle" onclick="toggleOptionalFields()">
                        + Add macronutrients (optional)
                    </button>
                    
                    <div class="optional-fields" id="optional-fields">
                        <div class="form-group">
                            <label>Carbohydrates</label>
                            <div class="macros-row">
                                <div class="macro-field">
                                    <label for="carbs">Carbs (g)</label>
                                    <div class="input-with-clear">
                                        <input type="number" id="carbs" name="carbs" value="{{ old('carbs') }}" step="0.1" min="0" placeholder="0">
                                        <button type="button" class="clear-btn" onclick="clearField('carbs')" title="Clear field">✕</button>
                                    </div>
                                </div>
                                <div class="macro-field">
                                    <label for="sugars">Sugars (g)</label>
                                    <div class="input-with-clear">
                                        <input type="number" id="sugars" name="sugars" value="{{ old('sugars') }}" step="0.1" min="0" placeholder="0">
                                        <button type="button" class="clear-btn" onclick="clearField('sugars')" title="Clear field">✕</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="protein">Protein (g)</label>
                            <div class="input-with-clear">
                                <input type="number" id="protein" name="protein" value="{{ old('protein') }}" step="0.1" min="0" placeholder="0">
                                <button type="button" class="clear-btn" onclick="clearField('protein')" title="Clear field">✕</button>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Save & Add</button>
            </form>

            {{-- <a href="{{ route('foods.daily') }}" class="btn btn-secondary">View Daily Tracking</a> --}}
        </div>
    </div>

    <script>
        // Initialize dark mode from localStorage (default to dark mode)
        function initDarkMode() {
            const isDarkMode = localStorage.getItem('darkMode') !== 'false'; // Default to true (dark mode)
            
            if (isDarkMode) {
                document.documentElement.setAttribute('data-theme', 'dark');
            } else {
                document.documentElement.removeAttribute('data-theme');
            }
        }

        function toggleOptionalFields() {
            const fields = document.getElementById('optional-fields');
            const toggle = document.querySelector('.optional-toggle');
            
            if (fields.classList.contains('show')) {
                fields.classList.remove('show');
                toggle.textContent = '+ Add macronutrients (optional)';
            } else {
                fields.classList.add('show');
                toggle.textContent = '- Hide macronutrients';
            }
        }

        // Real-time conversion between calories and kilojoules
        function convertCaloriesToKilojoules(calories) {
            return Math.round(calories * 4.184);
        }

        function convertKilojoulesToCalories(kilojoules) {
            return Math.round(kilojoules / 4.184 * 10) / 10;
        }

        function updateEnergyConversion() {
            const caloriesInput = document.getElementById('calories_value');
            const kilojoulesInput = document.getElementById('kilojoules_value');
            const hiddenEnergyValue = document.getElementById('energy_value');
            
            // Get the current values
            const calories = parseFloat(caloriesInput.value) || 0;
            const kilojoules = parseFloat(kilojoulesInput.value) || 0;
            
            // Determine which field was just updated by checking which one has focus
            const activeElement = document.activeElement;
            
            if (activeElement === caloriesInput && calories > 0) {
                // User is typing in calories field
                const convertedKilojoules = convertCaloriesToKilojoules(calories);
                kilojoulesInput.value = convertedKilojoules;
                hiddenEnergyValue.value = convertedKilojoules;
            } else if (activeElement === kilojoulesInput && kilojoules > 0) {
                // User is typing in kilojoules field
                const convertedCalories = convertKilojoulesToCalories(kilojoules);
                caloriesInput.value = convertedCalories;
                hiddenEnergyValue.value = kilojoules;
            } else if (calories > 0 && kilojoules === 0) {
                // Calories field has value but kilojoules is empty
                const convertedKilojoules = convertCaloriesToKilojoules(calories);
                kilojoulesInput.value = convertedKilojoules;
                hiddenEnergyValue.value = convertedKilojoules;
            } else if (kilojoules > 0 && calories === 0) {
                // Kilojoules field has value but calories is empty
                const convertedCalories = convertKilojoulesToCalories(kilojoules);
                caloriesInput.value = convertedCalories;
                hiddenEnergyValue.value = kilojoules;
            }
        }

        // Add event listeners for real-time conversion
        document.getElementById('calories_value').addEventListener('input', updateEnergyConversion);
        document.getElementById('kilojoules_value').addEventListener('input', updateEnergyConversion);

        // Combobox functionality for unit types
        let unitDropdown = null;
        let highlightedIndex = -1;
        let allUnits = [];

        function initUnitCombobox() {
            const unitInput = document.getElementById('unit_type');
            const dropdown = document.getElementById('unit-dropdown');
            
            // Load initial units
            loadUnits('');
            
            unitInput.addEventListener('input', function() {
                const query = this.value;
                loadUnits(query);
                highlightedIndex = -1;
            });
            
            unitInput.addEventListener('focus', function() {
                if (this.value) {
                    loadUnits(this.value);
                } else {
                    loadUnits('');
                }
                dropdown.classList.add('show');
            });
            
            unitInput.addEventListener('blur', function() {
                // Delay hiding to allow for option clicks
                setTimeout(() => {
                    dropdown.classList.remove('show');
                }, 200);
            });
            
            unitInput.addEventListener('keydown', function(e) {
                const options = dropdown.querySelectorAll('.combobox-option');
                
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    highlightedIndex = Math.min(highlightedIndex + 1, options.length - 1);
                    updateHighlight();
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    highlightedIndex = Math.max(highlightedIndex - 1, -1);
                    updateHighlight();
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    if (highlightedIndex >= 0 && options[highlightedIndex]) {
                        selectOption(options[highlightedIndex]);
                    }
                } else if (e.key === 'Escape') {
                    dropdown.classList.remove('show');
                    highlightedIndex = -1;
                }
            });
        }
        
        function loadUnits(query) {
            const url = `{{ route('foods.units') }}?q=${encodeURIComponent(query)}`;
            
            fetch(url)
                .then(response => response.json())
                .then(units => {
                    allUnits = units;
                    displayUnits(units);
                })
                .catch(error => {
                    console.error('Error loading units:', error);
                });
        }
        
        function displayUnits(units) {
            const dropdown = document.getElementById('unit-dropdown');
            dropdown.innerHTML = '';
            
            if (units.length === 0) {
                //dropdown.innerHTML = '<div class="combobox-option">No units found</div>';
                return;
            }
            
            units.forEach((unit, index) => {
                const option = document.createElement('div');
                option.className = 'combobox-option';
                option.textContent = unit;
                option.dataset.index = index;
                
                option.addEventListener('click', function() {
                    selectOption(this);
                });
                
                dropdown.appendChild(option);
            });
        }
        
        function updateHighlight() {
            const options = document.querySelectorAll('.combobox-option');
            options.forEach((option, index) => {
                option.classList.remove('highlighted');
                if (index === highlightedIndex) {
                    option.classList.add('highlighted');
                    option.scrollIntoView({ block: 'nearest' });
                }
            });
        }
        
        function selectOption(option) {
            const unitInput = document.getElementById('unit_type');
            unitInput.value = option.textContent;
            document.getElementById('unit-dropdown').classList.remove('show');
            highlightedIndex = -1;
        }

        // Clear field function
        function clearField(fieldId) {
            const field = document.getElementById(fieldId);
            if (field) {
                field.value = '';
                field.focus();
                
                // Trigger conversion for energy fields
                if (fieldId === 'calories_value' || fieldId === 'kilojoules_value') {
                    updateEnergyConversion();
                }
                
                // Trigger parsing for unit field
                if (fieldId === 'unit_type') {
                    // Clear the dropdown if it's open
                    const dropdown = document.getElementById('unit-dropdown');
                    if (dropdown) {
                        dropdown.classList.remove('show');
                    }
                }
            }
        }

        // Initialize combobox when page loads
        document.addEventListener('DOMContentLoaded', function() {
            initUnitCombobox();
        });

        // Auto-focus on food name field
        document.getElementById('name').focus();

        // Initialize dark mode on page load
        document.addEventListener('DOMContentLoaded', function() {
            initDarkMode();
        });
    </script>
</body>
</html>
