<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Badge extends Model
{
    use HasFactory;

    protected $table = 'badges';

    protected $fillable = [
        'title',
        'description',
        'icon'
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_badges')
                    ->withTimestamps()
                    ->withPivot('earned_at');
    }
}
