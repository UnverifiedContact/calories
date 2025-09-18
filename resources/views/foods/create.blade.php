<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Food - Calorie Tracker</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            line-height: 1.6;
        }

        .container {
            max-width: 480px;
            margin: 0 auto;
            padding: 1rem;
        }

        .header {
            background: white;
            padding: 1.5rem 1rem;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 1rem;
        }

        .header h1 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 0.5rem;
        }

        .header p {
            color: #64748b;
            font-size: 0.875rem;
        }

        .form-container {
            background: white;
            padding: 1.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }

        .form-group input {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e5e7eb;
            border-radius: 0.5rem;
            font-size: 1rem;
            transition: border-color 0.2s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #3b82f6;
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
            color: #dc2626;
        }

        .optional-section {
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e5e7eb;
        }

        .optional-toggle {
            background: none;
            border: none;
            color: #3b82f6;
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
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
            margin-top: 0.5rem;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        .success-message {
            background: #d1fae5;
            color: #065f46;
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.875rem;
        }

        .error-message {
            background: #fee2e2;
            color: #991b1b;
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.875rem;
        }

        .calories-display {
            background: #f0f9ff;
            color: #0c4a6e;
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-top: 0.5rem;
            font-size: 0.875rem;
            text-align: center;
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
            <h1>Add Food</h1>
            <p>Quickly add a new food item to your database</p>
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
                    <label for="name">Food Name <span class="required">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label for="unit_number">Unit Number <span class="required">*</span></label>
                    <input type="number" id="unit_number" name="unit_number" value="{{ old('unit_number', 1) }}" step="0.01" min="0.01" required>
                </div>

                <div class="form-group">
                    <label for="unit_type">Unit Type <span class="required">*</span></label>
                    <input type="text" id="unit_type" name="unit_type" value="{{ old('unit_type') }}" placeholder="e.g., bottle, slice, grams, cup" required>
                </div>

                <div class="form-group">
                    <label for="kilojoules">Kilojoules <span class="required">*</span></label>
                    <input type="number" id="kilojoules" name="kilojoules" value="{{ old('kilojoules') }}" min="1" required>
                    <div id="calories-display" class="calories-display" style="display: none;"></div>
                </div>

                <div class="optional-section">
                    <button type="button" class="optional-toggle" onclick="toggleOptionalFields()">
                        + Add macronutrients (optional)
                    </button>
                    
                    <div class="optional-fields" id="optional-fields">
                        <div class="form-group">
                            <label for="carbs">Carbs (g)</label>
                            <input type="number" id="carbs" name="carbs" value="{{ old('carbs') }}" step="0.1" min="0">
                        </div>

                        <div class="form-group">
                            <label for="sugars">Sugars (g)</label>
                            <input type="number" id="sugars" name="sugars" value="{{ old('sugars') }}" step="0.1" min="0">
                        </div>

                        <div class="form-group">
                            <label for="protein">Protein (g)</label>
                            <input type="number" id="protein" name="protein" value="{{ old('protein') }}" step="0.1" min="0">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Save & Add</button>
            </form>

            <a href="{{ route('foods.daily') }}" class="btn btn-secondary">View Daily Tracking</a>
        </div>
    </div>

    <script>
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

        // Show calories when kilojoules are entered
        document.getElementById('kilojoules').addEventListener('input', function() {
            const kilojoules = parseFloat(this.value);
            const caloriesDisplay = document.getElementById('calories-display');
            
            if (kilojoules > 0) {
                const calories = Math.round(kilojoules / 4.184 * 10) / 10;
                caloriesDisplay.textContent = `≈ ${calories} calories`;
                caloriesDisplay.style.display = 'block';
            } else {
                caloriesDisplay.style.display = 'none';
            }
        });

        // Auto-focus on name field
        document.getElementById('name').focus();
    </script>
</body>
</html>
