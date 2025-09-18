<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodLog extends Model
{
    protected $table = 'food_logs';

    protected $fillable = [
        'food_id',
        'quantity',
        'consumed_at',
    ];

    protected $casts = [
        'quantity' => 'float',
        'consumed_at' => 'date',
    ];

    /**
     * Relationship with food
     */
    public function food()
    {
        return $this->belongsTo(Food::class);
    }

    /**
     * Get total kilojoules for this log entry
     */
    public function getTotalKilojoulesAttribute()
    {
        return $this->food->kilojoules * $this->quantity;
    }

    /**
     * Get total calories for this log entry
     */
    public function getTotalCaloriesAttribute()
    {
        return round($this->total_kilojoules / 4.184, 1);
    }

    /**
     * Get total carbs for this log entry
     */
    public function getTotalCarbsAttribute()
    {
        return $this->food->carbs ? $this->food->carbs * $this->quantity : null;
    }

    /**
     * Get total sugars for this log entry
     */
    public function getTotalSugarsAttribute()
    {
        return $this->food->sugars ? $this->food->sugars * $this->quantity : null;
    }

    /**
     * Get total protein for this log entry
     */
    public function getTotalProteinAttribute()
    {
        return $this->food->protein ? $this->food->protein * $this->quantity : null;
    }
}
