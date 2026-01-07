<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Food extends Model
{
    use HasFactory;
    protected $table = 'foods';

    protected $fillable = [
        'user_id',
        'name',
        'meal_type',
        'calories',
        'protein',
        'carbs',
        'fat',
        'eaten_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
