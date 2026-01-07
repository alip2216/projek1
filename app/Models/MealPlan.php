<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MealPlan extends Model
{
    use HasFactory;

    protected $table = 'meal_plans';

    protected $fillable = [
        'bmi_category',
        'day',
        'breakfast',
        'lunch',
        'dinner',
    ];
}
