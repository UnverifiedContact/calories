<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Tracking - Calorie Tracker</title>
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
            margin-bottom: 1rem;
        }

        .date-picker {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .date-picker input {
            flex: 1;
            padding: 0.75rem;
            border: 2px solid var(--border-color);
            border-radius: 0.5rem;
            font-size: 1rem;
            background: var(--bg-secondary);
            color: var(--text-primary);
        }

        .date-picker input:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .btn {
            padding: 0.75rem 1rem;
            border: none;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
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
        }

        .btn-secondary:hover {
            background: var(--border-color);
        }

        .btn-small {
            padding: 0.5rem 0.75rem;
            font-size: 0.75rem;
        }

        .totals-card {
            background: var(--bg-secondary);
            padding: 1.5rem;
            border-radius: 0.75rem;
            box-shadow: var(--shadow);
            margin-bottom: 1rem;
        }

        .totals-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 1rem;
        }

        .totals-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .total-item {
            text-align: center;
        }

        .total-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--accent-color);
        }

        .total-label {
            font-size: 0.75rem;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .food-logs {
            background: var(--bg-secondary);
            border-radius: 0.75rem;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .food-logs-header {
            padding: 1rem;
            background: var(--bg-tertiary);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .food-logs-title {
            font-weight: 600;
            color: var(--text-primary);
        }

        .food-log-item {
            padding: 0.5rem 1rem;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.875rem;
            min-height: 2.5rem;
        }

        .food-log-item:last-child {
            border-bottom: none;
        }

        .food-log-item:hover {
            background: var(--bg-tertiary);
        }

        .food-info {
            flex: 1;
            min-width: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .food-name {
            font-weight: 500;
            color: var(--text-primary);
        }

        .food-details {
            font-size: 0.75rem;
            color: var(--text-secondary);
        }

        .food-calories {
            text-align: right;
            margin-left: 1rem;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .calories-value {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--accent-color);
        }

        .delete-btn {
            background: #ef4444;
            color: white;
            border: none;
            border-radius: 0.25rem;
            width: 24px;
            height: 24px;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.2s;
        }

        .delete-btn:hover {
            background: #dc2626;
        }

        .delete-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 200;
        }

        .delete-modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .delete-modal-content {
            background: var(--bg-secondary);
            border-radius: 0.75rem;
            padding: 1.5rem;
            width: 90%;
            max-width: 400px;
            box-shadow: var(--shadow-lg);
        }

        .delete-modal-header {
            margin-bottom: 1rem;
        }

        .delete-modal-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .delete-modal-message {
            color: var(--text-secondary);
            font-size: 0.875rem;
            line-height: 1.5;
        }

        .delete-modal-actions {
            display: flex;
            gap: 0.75rem;
            justify-content: flex-end;
            margin-top: 1.5rem;
        }

        .delete-modal-btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .delete-modal-btn-cancel {
            background: var(--bg-tertiary);
            color: var(--text-primary);
        }

        .delete-modal-btn-cancel:hover {
            background: var(--border-color);
        }

        .delete-modal-btn-confirm {
            background: #ef4444;
            color: white;
        }

        .delete-modal-btn-confirm:hover {
            background: #dc2626;
        }

        .empty-state {
            padding: 3rem 1rem;
            text-align: center;
            color: var(--text-secondary);
        }

        .empty-state h3 {
            font-size: 1.125rem;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        .quick-add {
            position: fixed;
            bottom: 1rem;
            right: 1rem;
            z-index: 50;
        }

        .quick-add-btn {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: var(--accent-color);
            color: white;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            box-shadow: var(--shadow-lg);
            transition: all 0.2s;
        }

        .quick-add-btn:hover {
            background: var(--accent-hover);
            transform: scale(1.05);
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 100;
        }

        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: var(--bg-secondary);
            border-radius: 0.75rem;
            padding: 1.5rem;
            width: 90%;
            max-width: 400px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-secondary);
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid var(--border-color);
            border-radius: 0.5rem;
            font-size: 1rem;
            background: var(--bg-secondary);
            color: var(--text-primary);
        }

        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .search-results {
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            margin-top: 0.5rem;
            background: var(--bg-secondary);
        }

        .search-result {
            padding: 0.75rem;
            border-bottom: 1px solid var(--border-color);
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .search-result:hover {
            background: var(--bg-tertiary);
        }

        .search-result:last-child {
            border-bottom: none;
        }

        .search-result-name {
            font-weight: 500;
            color: var(--text-primary);
        }

        .search-result-details {
            font-size: 0.75rem;
            color: var(--text-secondary);
            margin-top: 0.25rem;
        }

        .success-message {
            background: var(--success-bg);
            color: var(--success-color);
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.875rem;
        }


        @media (min-width: 640px) {
            .container {
                max-width: 600px;
            }
            
            .quick-add {
                position: static;
                margin-top: 1rem;
            }
            
            .quick-add-btn {
                width: auto;
                height: auto;
                border-radius: 0.5rem;
                padding: 0.75rem 1rem;
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            {{-- <h1>Daily Tracking</h1> --}}
            <div class="date-picker">
                <input type="date" id="date-picker" value="{{ $date }}" onchange="changeDate()">
                <a href="{{ route('foods.create', ['date' => $date]) }}" class="btn btn-secondary">Create New Food</a>
                <a href="{{ route('foods.settings', ['date' => $date]) }}" class="btn btn-secondary">⚙️</a>
            </div>
        </div>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <div class="totals-card">
            <div class="totals-title">Daily Totals</div>
            <div class="totals-grid">
                <div class="total-item">
                    <div class="total-value">
                        @if($energyUnit === 'calories')
                            {{ $dailyTotals['calories'] }}
                        @else
                            {{ number_format($dailyTotals['kilojoules']) }}
                        @endif
                    </div>
                    <div class="total-label">{{ ucfirst($energyUnit) }}</div>
                </div>
                <div class="total-item">
                    <div class="total-value">
                        @if($energyUnit === 'calories')
                            {{ number_format($dailyTotals['kilojoules']) }}
                        @else
                            {{ $dailyTotals['calories'] }}
                        @endif
                    </div>
                    <div class="total-label">
                        @if($energyUnit === 'calories')
                            Kilojoules
                        @else
                            Calories
                        @endif
                    </div>
                </div>
                @if($dailyTotals['carbs'] > 0)
                <div class="total-item">
                    <div class="total-value">{{ number_format($dailyTotals['carbs'], 1) }}</div>
                    <div class="total-label">Carbs (g)</div>
                </div>
                @endif
                @if($dailyTotals['protein'] > 0)
                <div class="total-item">
                    <div class="total-value">{{ number_format($dailyTotals['protein'], 1) }}</div>
                    <div class="total-label">Protein (g)</div>
                </div>
                @endif
            </div>
        </div>

        <div class="food-logs">
            <div class="food-logs-header">
                <div class="food-logs-title">Food Log ({{ $foodLogs->count() }} items)</div>
                <button class="quick-add-btn" onclick="openQuickAdd()">+</button>
                
            </div>

            @if($foodLogs->count() > 0)
                @foreach($foodLogs as $log)
                <div class="food-log-item">
                    <div class="food-info">
                        <span class="food-name">{{ $log->food->name }}</span>
                        <span class="food-details">
                            {{ $log->quantity }} {{ $log->food->unit_type }}{{ $log->quantity != 1 ? 's' : '' }}
                        </span>
                    </div>
                    <div class="food-calories">
                        <span class="calories-value">
                            @if($energyUnit === 'calories')
                                {{ $log->total_calories }} cal
                            @else
                                {{ number_format($log->total_kilojoules) }} kJ
                            @endif
                        </span>
                        <button class="delete-btn" onclick="deleteFoodLog({{ $log->id }})" title="Remove this food entry">-</button>
                    </div>
                </div>
                @endforeach
            @else
                <div class="empty-state">
                    <h3>No food logged today</h3>
                    <p>Start tracking your calories by adding food items.</p>
                </div>
            @endif
        </div>

        <div class="quick-add">
            {{-- <button class="quick-add-btn" onclick="openQuickAdd()">+</button> --}}
        </div>
    </div>

    <!-- Quick Add Modal -->
    <div class="modal" id="quick-add-modal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title">Quick Add Food</div>
                <button class="close-btn" onclick="closeQuickAdd()">&times;</button>
            </div>
            
            <form id="quick-add-form">
                @csrf
                <div class="form-group">
                    <label for="search-food">Search existing food</label>
                    <input type="text" id="search-food" placeholder="Type food name..." onkeyup="searchFoods()">
                    <div id="search-results" class="search-results" style="display: none;"></div>
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity</label>
                    <input type="number" id="quantity" name="quantity" value="1" step="0.1" min="0.1" required>
                </div>

                <input type="hidden" id="selected-food-id" name="food_id">
                <input type="hidden" name="consumed_at" value="{{ $date }}">

                <button type="submit" class="btn btn-primary" style="width: 100%;">Add to Log</button>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="delete-modal" id="delete-modal">
        <div class="delete-modal-content">
            <div class="delete-modal-header">
                <div class="delete-modal-title">Remove Food Entry</div>
                <div class="delete-modal-message">
                    Are you sure you want to remove this food entry from your log? This action cannot be undone.
                </div>
            </div>
            <div class="delete-modal-actions">
                <button class="delete-modal-btn delete-modal-btn-cancel" onclick="closeDeleteModal()">Cancel</button>
                <button class="delete-modal-btn delete-modal-btn-confirm" onclick="confirmDelete()">Remove</button>
            </div>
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

        function changeDate() {
            const date = document.getElementById('date-picker').value;
            window.location.href = `{{ route('foods.daily') }}?date=${date}`;
        }

        function openQuickAdd() {
            document.getElementById('quick-add-modal').classList.add('show');
            document.getElementById('search-food').focus();
        }

        function closeQuickAdd() {
            document.getElementById('quick-add-modal').classList.remove('show');
            document.getElementById('search-food').value = '';
            document.getElementById('search-results').style.display = 'none';
        }

        function searchFoods() {
            const query = document.getElementById('search-food').value;
            const resultsDiv = document.getElementById('search-results');
            
            if (query.length < 2) {
                resultsDiv.style.display = 'none';
                return;
            }

            fetch(`{{ route('foods.search') }}?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(foods => {
                    if (foods.length > 0) {
                        resultsDiv.innerHTML = foods.map(food => {
                            const energyValue = '{{ $energyUnit }}' === 'calories' 
                                ? Math.round(food.kilojoules / 4.184 * 10) / 10 + ' cal'
                                : food.kilojoules + ' kJ';
                            return `
                                <div class="search-result" onclick="selectFood(${food.id}, '${food.name}', ${food.unit_number}, '${food.unit_type}')">
                                    <div class="search-result-name">${food.name}</div>
                                    <div class="search-result-details">${food.unit_number} ${food.unit_type} • ${energyValue}</div>
                                </div>
                            `;
                        }).join('');
                        resultsDiv.style.display = 'block';
                    } else {
                        resultsDiv.innerHTML = '<div class="search-result">No foods found</div>';
                        resultsDiv.style.display = 'block';
                    }
                })
                .catch(error => {
                    console.error('Error searching foods:', error);
                });
        }

        function selectFood(id, name, unitNumber, unitType) {
            document.getElementById('selected-food-id').value = id;
            document.getElementById('search-food').value = name;
            document.getElementById('search-results').style.display = 'none';
        }

        document.getElementById('quick-add-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('{{ route("foods.log") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => {
                if (response.ok) {
                    window.location.reload();
                } else {
                    throw new Error('Failed to log food');
                }
            })
            .catch(error => {
                console.error('Error logging food:', error);
                alert('Failed to log food. Please try again.');
            });
        });

        // Close modal when clicking outside
        document.getElementById('quick-add-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeQuickAdd();
            }
        });

        // Close delete modal when clicking outside
        document.getElementById('delete-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });

        // Initialize dark mode on page load
        document.addEventListener('DOMContentLoaded', function() {
            initDarkMode();
        });

        let currentFoodLogId = null;

        function deleteFoodLog(foodLogId) {
            currentFoodLogId = foodLogId;
            document.getElementById('delete-modal').classList.add('show');
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.remove('show');
            currentFoodLogId = null;
        }

        function confirmDelete() {
            if (currentFoodLogId) {
                fetch(`{{ url('foods/log') }}/${currentFoodLogId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (response.ok) {
                        return response.json();
                    } else {
                        throw new Error(`Server error: ${response.status}`);
                    }
                })
                .then(data => {
                    console.log('Success:', data);
                    closeDeleteModal();
                    window.location.reload();
                })
                .catch(error => {
                    console.error('Error deleting food entry:', error);
                    alert('Failed to remove food entry. Please try again.');
                });
            }
        }
    </script>
</body>
</html>
