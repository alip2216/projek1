<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BmiHistory extends Model
{
    use HasFactory;

    protected $table = 'bmi_histories';

    protected $fillable = [
        'user_id',
        'height',
        'weight',
        'bmi',
        'bmr',
        'tdee',
        'status',
        'recommendation'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
