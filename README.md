# Calorie Tracker - Laravel Food Tracking App

A minimal, mobile-first food tracking application built with Laravel 12. This MVP focuses on extremely fast and simple food entry with calorie and macronutrient tracking.

## Features

### Add Food Screen
- **Minimal form design** with essential fields visible by default
- **Expandable optional fields** for macronutrients (carbs, sugars, protein)
- **Real-time calorie conversion** from kilojoules (1 kcal ≈ 4.184 kJ)
- **"Save & Add" functionality** for rapid multiple entries
- **Mobile-first responsive design**

### Daily Tracking Screen
- **Calendar picker** for date selection
- **Daily totals display** showing calories, kilojoules, and macronutrients
- **Food log table** with detailed consumption tracking
- **Quick-add modal** for logging existing foods
- **Fractional quantity support** (e.g., 0.5 bottle, 2.5 slices)

## Data Model

### Foods Table
- `id` - Primary key
- `name` - Food name (required)
- `unit_number` - Numeric portion per unit (required, default: 1)
- `unit_type` - Unit of measure (required)
- `kilojoules` - Energy per unit (required)
- `carbs` - Carbohydrates per unit (optional)
- `sugars` - Sugars per unit (optional)
- `protein` - Protein per unit (optional)
- `created_at`, `updated_at` - Timestamps

### Food Logs Table
- `id` - Primary key
- `food_id` - Foreign key to foods table
- `quantity` - Number of units consumed (default: 1)
- `consumed_at` - Date of consumption (default: today)
- `created_at`, `updated_at` - Timestamps

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd calories
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database setup**
   ```bash
   php artisan migrate
   php artisan db:seed --class=FoodSeeder
   ```

5. **Start the development server**
   ```bash
   php artisan serve
   ```

6. **Access the application**
   - Open your browser to `http://localhost:8000`
   - The app will redirect to the daily tracking view

## Usage

### Adding New Foods
1. Click "Add Food" from the daily tracking screen
2. Fill in the required fields:
   - **Food Name**: What the food is (e.g., "Coca-Cola", "Apple")
   - **Unit Number**: Numeric portion (e.g., 1, 0.5, 200)
   - **Unit Type**: Unit of measure (e.g., "bottle", "slice", "grams")
   - **Kilojoules**: Energy content per unit
3. Optionally expand macronutrients for detailed tracking
4. Click "Save & Add" to add the food and stay on the form

### Daily Tracking
1. Use the calendar picker to select a date
2. View daily totals for calories, kilojoules, and macronutrients
3. See all logged foods for the selected date
4. Use the "+" button for quick-add functionality

### Quick Add
1. Click the floating "+" button on the daily tracking screen
2. Search for existing foods by name
3. Enter the quantity consumed
4. Click "Add to Log" to record consumption

## Technical Details

- **Framework**: Laravel 12
- **Database**: SQLite (default)
- **Frontend**: Vanilla JavaScript with responsive CSS
- **Design**: Mobile-first with desktop enhancements
- **Calorie Conversion**: 1 kcal = 4.184 kJ (stored as kJ, displayed as calories)

## Sample Data

The application comes with sample foods including:
- Apple, Banana, Coca-Cola
- White Bread, Chicken Breast, French Fries
- Milk, Potato

## Development

### Running Tests
```bash
php artisan test
```

### Code Style
```bash
php artisan pint
```

### Database Reset
```bash
php artisan migrate:fresh --seed
```

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).