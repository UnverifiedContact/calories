<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Calorie Tracker</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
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

        .settings-card {
            background: var(--bg-secondary);
            padding: 1.5rem;
            border-radius: 0.75rem;
            box-shadow: var(--shadow);
            margin-bottom: 1rem;
        }

        .setting-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .setting-item:last-child {
            border-bottom: none;
        }

        .setting-info {
            flex: 1;
        }

        .setting-title {
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .setting-description {
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        .toggle-switch {
            position: relative;
            width: 48px;
            height: 24px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: var(--border-color);
            transition: 0.3s;
            border-radius: 24px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: 0.3s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: var(--accent-color);
        }

        input:checked + .slider:before {
            transform: translateX(24px);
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

        .success-message {
            background: var(--success-bg);
            color: var(--success-color);
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.875rem;
        }

        .theme-preview {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .preview-box {
            width: 20px;
            height: 20px;
            border-radius: 0.25rem;
            border: 1px solid var(--border-color);
        }

        .preview-light {
            background: #f8fafc;
        }

        .preview-dark {
            background: #0f172a;
        }

        .energy-unit-toggle {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
        }

        .energy-unit-labels {
            display: flex;
            gap: 1rem;
            font-size: 0.875rem;
        }

        .energy-label {
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            color: var(--text-secondary);
            transition: all 0.2s;
        }

        .energy-label.active {
            color: var(--accent-color);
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
            <h1>Settings</h1>
            <a href="{{ route('foods.daily', ['date' => $date]) }}" class="back-btn">
                ← Back
            </a>
        </div>

        <div class="settings-card">
            <div class="setting-item">
                <div class="setting-info">
                    <div class="setting-title">Dark Mode</div>
                    <div class="setting-description">Switch between light and dark themes</div>
                    <div class="theme-preview">
                        <div class="preview-box preview-light"></div>
                        <div class="preview-box preview-dark"></div>
                    </div>
                </div>
                <label class="toggle-switch">
                    <input type="checkbox" id="dark-mode-toggle" onchange="toggleDarkMode()">
                    <span class="slider"></span>
                </label>
            </div>
        </div>

        <div class="settings-card">
            <div class="setting-item">
                <div class="setting-info">
                    <div class="setting-title">Energy Unit</div>
                    <div class="setting-description">Choose between calories and kilojoules for energy tracking</div>
                </div>
                <div class="energy-unit-toggle">
                    <form id="energy-unit-form" action="{{ route('foods.settings.update') }}" method="POST" style="display: none;">
                        @csrf
                        <input type="hidden" name="energy_unit_value" id="energy-unit-value" value="{{ $energyUnit }}">
                    </form>
                    <label class="toggle-switch">
                        <input type="checkbox" id="energy-unit-toggle" {{ $energyUnit === 'kilojoules' ? 'checked' : '' }} onchange="saveEnergyUnit()">
                        <span class="slider"></span>
                    </label>
                    <div class="energy-unit-labels">
                        <span class="energy-label {{ $energyUnit === 'calories' ? 'active' : '' }}" id="calories-label">Calories</span>
                        <span class="energy-label {{ $energyUnit === 'kilojoules' ? 'active' : '' }}" id="kilojoules-label">Kilojoules</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="settings-card">
            <div class="setting-item">
                <div class="setting-info">
                    <div class="setting-title">Reset Data</div>
                    <div class="setting-description">Clear all food logs and reset to default</div>
                </div>
                <button class="btn btn-secondary" onclick="confirmReset()">Reset</button>
            </div>
        </div>

        <div class="settings-card">
            <div class="setting-item">
                <div class="setting-info">
                    <div class="setting-title">About</div>
                    <div class="setting-description">Calorie Tracker v1.0 - Minimal food tracking app</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize dark mode from localStorage (default to dark mode)
        function initDarkMode() {
            const isDarkMode = localStorage.getItem('darkMode') !== 'false'; // Default to true (dark mode)
            document.getElementById('dark-mode-toggle').checked = isDarkMode;
            
            if (isDarkMode) {
                document.documentElement.setAttribute('data-theme', 'dark');
            } else {
                document.documentElement.removeAttribute('data-theme');
            }
        }

        // Toggle dark mode
        function toggleDarkMode() {
            const isDarkMode = document.getElementById('dark-mode-toggle').checked;
            
            if (isDarkMode) {
                document.documentElement.setAttribute('data-theme', 'dark');
                localStorage.setItem('darkMode', 'true');
            } else {
                document.documentElement.removeAttribute('data-theme');
                localStorage.setItem('darkMode', 'false');
            }
        }

        // Save energy unit setting automatically
        function saveEnergyUnit() {
            const isKilojoules = document.getElementById('energy-unit-toggle').checked;
            const caloriesLabel = document.getElementById('calories-label');
            const kilojoulesLabel = document.getElementById('kilojoules-label');
            const energyUnit = isKilojoules ? 'kilojoules' : 'calories';
            
            // Update visual labels immediately
            if (isKilojoules) {
                caloriesLabel.classList.remove('active');
                kilojoulesLabel.classList.add('active');
            } else {
                caloriesLabel.classList.add('active');
                kilojoulesLabel.classList.remove('active');
            }
            
            // Update the hidden form value and submit
            document.getElementById('energy-unit-value').value = energyUnit;
            document.getElementById('energy-unit-form').submit();
        }

        // Reset data confirmation
        function confirmReset() {
            if (confirm('Are you sure you want to reset all data? This action cannot be undone.')) {
                // In a real app, this would make an API call to reset data
                alert('Reset functionality would be implemented here. For now, you can manually clear the database.');
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            initDarkMode();
        });
    </script>
</body>
</html>
