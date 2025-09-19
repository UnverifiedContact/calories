<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Food - Calorie Tracker</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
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
            margin-bottom: 0.75rem;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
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
            margin-top: 1rem;
            padding-top: 1rem;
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
            margin-bottom: 0.125rem;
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
            margin-top: 0.25rem;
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
            margin-bottom: 0.125rem;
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
            margin-bottom: 0.125rem;
            font-weight: 500;
        }

        .foods-table-section {
            margin-top: 2rem;
            background: var(--bg-secondary);
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: var(--shadow);
        }

        .section-header {
            margin-bottom: 1.5rem;
        }

        .section-header h2 {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .section-header p {
            color: var(--text-secondary);
            font-size: 0.875rem;
        }

        .table-container {
            overflow-x: auto;
            border-radius: 0.5rem;
            border: 1px solid var(--border-color);
        }

        .foods-table {
            width: 100%;
            border-collapse: collapse;
            background: var(--bg-secondary);
        }

        .foods-table th {
            background: var(--bg-tertiary);
            color: var(--text-primary);
            font-weight: 600;
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.875rem;
        }

        /* DataTables styling */
        .dataTables_wrapper {
            font-family: inherit;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_processing,
        .dataTables_wrapper .dataTables_paginate {
            color: var(--text-primary);
        }

        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            background: var(--bg-secondary);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
            border-radius: 0.375rem;
            padding: 0.25rem 0.5rem;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            background: var(--bg-secondary);
            color: var(--text-primary) !important;
            border: 1px solid var(--border-color);
            border-radius: 0.375rem;
            margin: 0 0.125rem;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: var(--bg-tertiary);
            border-color: var(--accent-color);
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--accent-color);
            color: white !important;
            border-color: var(--accent-color);
        }

        .foods-table td {
            padding: 0.75rem;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-primary);
            font-size: 0.875rem;
        }

        .foods-table tbody tr:hover {
            background: var(--bg-tertiary);
        }

        .clickable-row {
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .clickable-row:hover {
            background: var(--bg-tertiary) !important;
        }

        .foods-table tbody tr:last-child td {
            border-bottom: none;
        }

        .food-name {
            font-weight: 500;
        }

        .energy-value {
            font-weight: 500;
            color: var(--accent-color);
        }

        .date-added {
            color: var(--text-muted);
            font-size: 0.8rem;
        }

        /* Right align numeric columns */
        .foods-table td:nth-child(2), /* Qty */
        .foods-table td:nth-child(4), /* Energy */
        .foods-table td:nth-child(5), /* Carbs */
        .foods-table td:nth-child(6), /* Sugars */
        .foods-table td:nth-child(7)  /* Protein */ {
            text-align: right;
        }

        .empty-state {
            text-align: center;
            padding: 2rem;
            color: var(--text-muted);
        }

        .actions {
            text-align: center;
            width: 60px;
        }

        .edit-btn {
            background: var(--bg-tertiary);
            border: none;
            border-radius: 0.375rem;
            padding: 0.25rem 0.5rem;
            cursor: pointer;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .edit-btn:hover {
            background: var(--accent-color);
            transform: scale(1.05);
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
        }

        .modal-content {
            background: var(--bg-secondary);
            margin: 2% auto;
            padding: 0;
            border-radius: 0.75rem;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: var(--shadow-lg);
            animation: modalSlideIn 0.3s ease-out;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        .modal-header h2 {
            margin: 0;
            color: var(--text-primary);
            font-size: 1.25rem;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-muted);
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.375rem;
            transition: all 0.2s;
        }

        .close-btn:hover {
            background: var(--bg-tertiary);
            color: var(--text-primary);
        }

        .modal form {
            padding: 1rem;
        }

        .modal-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 1rem;
            padding-top: 0.75rem;
            border-top: 1px solid var(--border-color);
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
                                <button type="button" class="clear-btn" onclick="clearField('unit_type')" title="Clear field" tabindex="-1">✕</button>
                                <div class="combobox-dropdown" id="unit-dropdown"></div>
                            </div>
                        </div>
                        <div class="food-field">
                            <label for="name">Food Name</label>
                            <div class="input-with-clear">
                                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Pepsi, bread, chicken" required autofocus>
                                <button type="button" class="clear-btn" onclick="clearField('name')" title="Clear field" tabindex="-1">✕</button>
                            </div>
                        </div>
                    </div>
                    <div class="field-hint">Example: 1 bottle of Pepsi</div>
                </div>

                <div class="form-group">
                    {{-- <label>Energy <span class="required">*</span></label> --}}
                    <div class="energy-input-group">
                        <div class="energy-field">
                            <label for="calories_value">Calories</label>
                            <div class="input-with-clear">
                                <input type="number" id="calories_value" name="calories_value" value="{{ old('calories_value') }}" min="0.1" step="0.1" placeholder="0">
                                    <button type="button" class="clear-btn" onclick="clearField('calories_value')" title="Clear field" tabindex="-1">✕</button>
                            </div>
                        </div>
                        <div class="energy-separator">|</div>
                        <div class="energy-field">
                            <label for="kilojoules_value">Kilojoules</label>
                            <div class="input-with-clear">
                                <input type="number" id="kilojoules_value" name="kilojoules_value" value="{{ old('kilojoules_value') }}" min="0.1" step="0.1" placeholder="0">
                                    <button type="button" class="clear-btn" onclick="clearField('kilojoules_value')" title="Clear field" tabindex="-1">✕</button>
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
                                        <button type="button" class="clear-btn" onclick="clearField('carbs')" title="Clear field" tabindex="-1">✕</button>
                                    </div>
                                </div>
                                <div class="macro-field">
                                    <label for="sugars">Sugars (g)</label>
                                    <div class="input-with-clear">
                                        <input type="number" id="sugars" name="sugars" value="{{ old('sugars') }}" step="0.1" min="0" placeholder="0">
                                        <button type="button" class="clear-btn" onclick="clearField('sugars')" title="Clear field" tabindex="-1">✕</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="protein">Protein (g)</label>
                            <div class="input-with-clear">
                                <input type="number" id="protein" name="protein" value="{{ old('protein') }}" step="0.1" min="0" placeholder="0">
                                <button type="button" class="clear-btn" onclick="clearField('protein')" title="Clear field" tabindex="-1">✕</button>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Save & Add</button>
            </form>

            {{-- <a href="{{ route('foods.daily') }}" class="btn btn-secondary">View Daily Tracking</a> --}}
        </div>

        <!-- Existing Foods Table -->
        <div class="foods-table-section">
            <div class="section-header">
                <h2>Existing Foods</h2>
                <p>All foods in your database</p>
            </div>
            
            @if($foods->count() > 0)
                <div class="table-container">
                    <table class="foods-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Qty</th>
                                <th>Unit</th>
                                <th>{{ $energyUnit === 'calories' ? 'Cal' : 'kJ' }}</th>
                                <th>Carbs</th>
                                <th>Sugars</th>
                                <th>Protein</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($foods as $food)
                                <tr class="clickable-row" onclick="openEditModal({{ $food->id }})" title="Click to edit food">
                                    <td class="food-name">{{ $food->name }}</td>
                                    <td>{{ $food->unit_number }}</td>
                                    <td>{{ $food->unit_type }}</td>
                                    <td class="energy-value">
                                        @if($energyUnit === 'calories')
                                            {{ round($food->kilojoules / 4.184, 1) }}
                                        @else
                                            {{ $food->kilojoules }}
                                        @endif
                                    </td>
                                    <td>{{ $food->carbs ?? '-' }}</td>
                                    <td>{{ $food->sugars ?? '-' }}</td>
                                    <td>{{ $food->protein ?? '-' }}</td>
                                    <td class="actions">
                                        <button class="edit-btn" onclick="event.stopPropagation(); openEditModal({{ $food->id }})" title="Edit food">
                                            ✏️
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <p>No foods added yet. Create your first food item above!</p>
                </div>
            @endif
        </div>

        <!-- Edit Food Modal -->
        <div id="editModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Edit Food</h2>
                    <button class="close-btn" onclick="closeEditModal()">&times;</button>
                </div>
                <form id="editForm" action="{{ route('foods.update', 0) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label>Food Details <span class="required">*</span></label>
                        <div class="food-details-row">
                            <div class="food-field">
                                <label for="edit_unit_number">Number</label>
                                <input type="number" id="edit_unit_number" name="unit_number" step="0.01" min="0.01" placeholder="1" required>
                            </div>
                            <div class="food-field">
                                <label for="edit_unit_type">Unit</label>
                                <div class="combobox-container">
                                    <input type="text" id="edit_unit_type" name="unit_type" placeholder="bottle, slice, grams" required autocomplete="off">
                                    <button type="button" class="clear-btn" onclick="clearField('edit_unit_type')" title="Clear field" tabindex="-1">✕</button>
                                    <div class="combobox-dropdown" id="edit-unit-dropdown"></div>
                                </div>
                            </div>
                            <div class="food-field">
                                <label for="edit_name">Food Name</label>
                                <div class="input-with-clear">
                                    <input type="text" id="edit_name" name="name" placeholder="Pepsi, bread, chicken" required>
                                    <button type="button" class="clear-btn" onclick="clearField('edit_name')" title="Clear field" tabindex="-1">✕</button>
                                </div>
                            </div>
                        </div>
                        <div class="field-hint">Example: 1 bottle of Pepsi</div>
                    </div>

                    <div class="form-group">
                        {{-- <label>Energy <span class="required">*</span></label> --}}
                        <div class="energy-input-group">
                            <div class="energy-field">
                                <label for="edit_calories_value">Calories</label>
                                <div class="input-with-clear">
                                    <input type="number" id="edit_calories_value" name="calories_value" min="0.1" step="0.1" placeholder="0">
                                    <button type="button" class="clear-btn" onclick="clearField('edit_calories_value')" title="Clear field" tabindex="-1">✕</button>
                                </div>
                            </div>
                            <div class="energy-separator">|</div>
                            <div class="energy-field">
                                <label for="edit_kilojoules_value">Kilojoules</label>
                                <div class="input-with-clear">
                                    <input type="number" id="edit_kilojoules_value" name="kilojoules_value" min="0.1" step="0.1" placeholder="0">
                                    <button type="button" class="clear-btn" onclick="clearField('edit_kilojoules_value')" title="Clear field" tabindex="-1">✕</button>
                                </div>
                            </div>
                        </div>
                        <!-- Hidden field to store the final kilojoules value for database -->
                        <input type="hidden" id="edit_energy_value" name="energy_value">
                        <input type="hidden" id="edit_energy_unit" name="energy_unit" value="kilojoules">
                    </div>

                    <div class="form-group">
                        <label>Macronutrients</label>
                        <div class="macros-row">
                            <div class="macro-field">
                                <label for="edit_carbs">Carbs</label>
                                <div class="input-with-clear">
                                    <input type="number" id="edit_carbs" name="carbs" step="0.1" min="0" placeholder="0">
                                    <button type="button" class="clear-btn" onclick="clearField('edit_carbs')" title="Clear field" tabindex="-1">✕</button>
                                </div>
                            </div>
                            <div class="macro-field">
                                <label for="edit_sugars">Sugars</label>
                                <div class="input-with-clear">
                                    <input type="number" id="edit_sugars" name="sugars" step="0.1" min="0" placeholder="0">
                                    <button type="button" class="clear-btn" onclick="clearField('edit_sugars')" title="Clear field" tabindex="-1">✕</button>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="edit_protein">Protein</label>
                            <div class="input-with-clear">
                                <input type="number" id="edit_protein" name="protein" step="0.1" min="0" placeholder="0">
                                <button type="button" class="clear-btn" onclick="clearField('edit_protein')" title="Clear field" tabindex="-1">✕</button>
                            </div>
                        </div>
                    </div>

                    <div class="modal-actions">
                        <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Food</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- jQuery and DataTables JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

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

        // Add event listeners for modal energy conversion
        document.getElementById('edit_calories_value').addEventListener('input', updateEditEnergyConversion);
        document.getElementById('edit_kilojoules_value').addEventListener('input', updateEditEnergyConversion);

        // Energy conversion for edit modal
        function updateEditEnergyConversion() {
            const caloriesInput = document.getElementById('edit_calories_value');
            const kilojoulesInput = document.getElementById('edit_kilojoules_value');
            const hiddenEnergyValue = document.getElementById('edit_energy_value');
            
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

        // Initialize DataTables
        function initDataTable() {
            if (document.querySelector('.foods-table')) {
                $('.foods-table').DataTable({
                    "pageLength": 10,
                    "lengthMenu": [5, 10, 25, 50],
                    "order": [[0, "desc"]], // Sort by first column (Food Name) descending by default
                    "columnDefs": [
                        { "orderable": true, "targets": "_all" }
                    ],
                    "language": {
                        "search": "Search foods:",
                        "lengthMenu": "Show _MENU_ foods per page",
                        "info": "Showing _START_ to _END_ of _TOTAL_ foods",
                        "infoEmpty": "No foods available",
                        "infoFiltered": "(filtered from _MAX_ total foods)"
                    }
                });
            }
        }

        // Modal functionality
        function openEditModal(foodId) {
            // Fetch food data
            fetch(`/foods/${foodId}`)
                .then(response => response.json())
                .then(food => {
                    // Populate form fields
                    document.getElementById('edit_name').value = food.name;
                    document.getElementById('edit_unit_number').value = food.unit_number;
                    document.getElementById('edit_unit_type').value = food.unit_type;
                    
                    // Convert kilojoules to calories for display
                    const calories = Math.round(food.kilojoules / 4.184 * 10) / 10;
                    document.getElementById('edit_calories_value').value = calories;
                    document.getElementById('edit_kilojoules_value').value = food.kilojoules;
                    document.getElementById('edit_energy_value').value = food.kilojoules;
                    
                    // Populate macronutrients
                    document.getElementById('edit_carbs').value = food.carbs || '';
                    document.getElementById('edit_sugars').value = food.sugars || '';
                    document.getElementById('edit_protein').value = food.protein || '';
                    
                    // Update form action URL
                    document.getElementById('editForm').action = `/foods/${foodId}`;
                    
                    // Show modal
                    document.getElementById('editModal').style.display = 'block';
                    document.body.style.overflow = 'hidden';
                })
                .catch(error => {
                    console.error('Error fetching food data:', error);
                    alert('Error loading food data. Please try again.');
                });
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target === modal) {
                closeEditModal();
            }
        }

        // Initialize combobox when page loads
        document.addEventListener('DOMContentLoaded', function() {
            initUnitCombobox();
            initDataTable();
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
