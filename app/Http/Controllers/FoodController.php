<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\FoodLog;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FoodController extends Controller
{
    /**
     * Show the add food form
     */
    public function create(Request $request)
    {
        $date = $request->get('date', now()->format('Y-m-d'));
        $energyUnit = Setting::get('energy_unit', 'calories');

        // Get all foods for the table (DataTables handles pagination client-side)
        $foods = Food::all();

        return view('foods.create', compact('energyUnit', 'date', 'foods'));
    }

    /**
     * Store a new food item
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'unit_number' => 'required|numeric|min:0.01',
            'unit_type' => 'required|string|max:255',
            'energy_value' => 'required|numeric|min:0.1',
            'energy_unit' => 'required|in:calories,kilojoules',
            'calories_value' => 'nullable|numeric|min:0.1',
            'kilojoules_value' => 'nullable|numeric|min:0.1',
            'carbs' => 'nullable|numeric|min:0',
            'sugars' => 'nullable|numeric|min:0',
            'protein' => 'nullable|numeric|min:0',
        ], [
            'energy_value.required' => 'Please enter an energy value in either calories or kilojoules.',
            'energy_value.min' => 'Energy value must be at least 0.1.',
        ]);

        // Use the energy_value (which contains kilojoules from JavaScript conversion)
        $kilojoules = round($validated['energy_value']);

        $foodData = [
            'name' => $validated['name'],
            'unit_number' => $validated['unit_number'],
            'unit_type' => $validated['unit_type'],
            'kilojoules' => $kilojoules,
            'carbs' => $validated['carbs'],
            'sugars' => $validated['sugars'],
            'protein' => $validated['protein'],
        ];

        $food = Food::create($foodData);

        return redirect()->route('foods.create')
            ->with('success', 'Food added successfully!')
            ->with('food', $food);
    }

    /**
     * Show a specific food item (for API)
     */
    public function show(Food $food)
    {
        return response()->json($food);
    }

    /**
     * Update an existing food item
     */
    public function update(Request $request, Food $food)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'unit_number' => 'required|numeric|min:0.01',
            'unit_type' => 'required|string|max:255',
            'energy_value' => 'required|numeric|min:0.1',
            'energy_unit' => 'required|in:calories,kilojoules',
            'calories_value' => 'nullable|numeric|min:0.1',
            'kilojoules_value' => 'nullable|numeric|min:0.1',
            'carbs' => 'nullable|numeric|min:0',
            'sugars' => 'nullable|numeric|min:0',
            'protein' => 'nullable|numeric|min:0',
        ], [
            'energy_value.required' => 'Please enter an energy value in either calories or kilojoules.',
            'energy_value.min' => 'Energy value must be at least 0.1.',
        ]);

        // Use the energy_value (which contains kilojoules from JavaScript conversion)
        $kilojoules = round($validated['energy_value']);

        $food->update([
            'name' => $validated['name'],
            'unit_number' => $validated['unit_number'],
            'unit_type' => $validated['unit_type'],
            'kilojoules' => $kilojoules,
            'carbs' => $validated['carbs'],
            'sugars' => $validated['sugars'],
            'protein' => $validated['protein'],
        ]);

        return redirect()->route('foods.create')
            ->with('success', 'Food updated successfully!');
    }

    /**
     * Show daily tracking view
     */
    public function daily(Request $request)
    {
        $date = $request->get('date', now()->format('Y-m-d'));
        $energyUnit = Setting::get('energy_unit', 'calories');

        $foodLogs = FoodLog::with('food')
            ->whereDate('consumed_at', $date)
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate daily totals
        $dailyTotals = [
            'kilojoules' => $foodLogs->sum('total_kilojoules'),
            'calories' => round($foodLogs->sum('total_kilojoules') / 4.184, 1),
            'carbs' => $foodLogs->sum('total_carbs'),
            'sugars' => $foodLogs->sum('total_sugars'),
            'protein' => $foodLogs->sum('total_protein'),
        ];

        return view('foods.daily', compact('foodLogs', 'dailyTotals', 'date', 'energyUnit'));
    }

    /**
     * Log food consumption
     */
    public function log(Request $request)
    {
        $validated = $request->validate([
            'food_id' => 'required|exists:foods,id',
            'quantity' => 'required|numeric|min:0.01',
            'consumed_at' => 'nullable|date',
        ]);

        $validated['consumed_at'] = $validated['consumed_at'] ?? now()->format('Y-m-d');

        FoodLog::create($validated);

        return redirect()->route('foods.daily', ['date' => $validated['consumed_at']])
            ->with('success', 'Food logged successfully!');
    }

    /**
     * Delete a food log entry
     */
    public function deleteLog(Request $request, FoodLog $foodLog)
    {
        $date = $foodLog->consumed_at->format('Y-m-d');
        $foodLog->delete();

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Food entry removed successfully!']);
        }

        return redirect()->route('foods.daily', ['date' => $date])
            ->with('success', 'Food entry removed successfully!');
    }

    /**
     * Get existing foods for quick selection
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');

        $foods = Food::where('name', 'like', "%{$query}%")
            ->orderBy('name')
            ->limit(10)
            ->get();

        return response()->json($foods);
    }

    /**
     * Get existing unit types for combobox
     */
    public function getUnits(Request $request)
    {
        $query = $request->get('q', '');

        $units = Food::select('unit_type')
            ->distinct()
            ->where('unit_type', 'like', "%{$query}%")
            ->orderBy('unit_type')
            ->limit(20)
            ->pluck('unit_type');

        return response()->json($units);
    }

    /**
     * Show settings page
     */
    public function settings(Request $request)
    {
        $date = $request->get('date', now()->format('Y-m-d'));
        $energyUnit = Setting::get('energy_unit', 'calories');
        return view('foods.settings', compact('energyUnit', 'date'));
    }

    /**
     * Update settings
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'energy_unit_value' => 'required|in:calories,kilojoules',
        ]);

        Setting::set('energy_unit', $validated['energy_unit_value']);

        return redirect()->route('foods.settings')
            ->with('success', 'Energy unit preference updated!');
    }
}
