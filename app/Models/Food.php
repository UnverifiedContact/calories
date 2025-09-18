<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    protected $table = 'foods';

    protected $fillable = [
        'name',
        'unit_number',
        'unit_type',
        'kilojoules',
        'carbs',
        'sugars',
        'protein',
    ];

    protected $casts = [
        'unit_number' => 'float',
        'kilojoules' => 'integer',
        'carbs' => 'float',
        'sugars' => 'float',
        'protein' => 'float',
    ];

    /**
     * Get calories from kilojoules (1 kcal ≈ 4.184 kJ)
     */
    public function getCaloriesAttribute()
    {
        return round($this->kilojoules / 4.184, 1);
    }

    /**
     * Get calories per unit
     */
    public function getCaloriesPerUnitAttribute()
    {
        return round($this->kilojoules / 4.184, 1);
    }

    /**
     * Relationship with food logs
     */
    public function foodLogs()
    {
        return $this->hasMany(FoodLog::class);
    }
}
