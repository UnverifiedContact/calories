<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\FoodLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FoodController extends Controller
{
    /**
     * Show the add food form
     */
    public function create()
    {
        return view('foods.create');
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
            'kilojoules' => 'required|integer|min:1',
            'carbs' => 'nullable|numeric|min:0',
            'sugars' => 'nullable|numeric|min:0',
            'protein' => 'nullable|numeric|min:0',
        ]);

        $food = Food::create($validated);

        return redirect()->route('foods.create')
            ->with('success', 'Food added successfully!')
            ->with('food', $food);
    }

    /**
     * Show daily tracking view
     */
    public function daily(Request $request)
    {
        $date = $request->get('date', now()->format('Y-m-d'));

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

        return view('foods.daily', compact('foodLogs', 'dailyTotals', 'date'));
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
     * Show settings page
     */
    public function settings()
    {
        return view('foods.settings');
    }
}
