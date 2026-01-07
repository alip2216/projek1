<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;
    protected $table = 'articles';

    /**
     * Kolom yang bisa diisi secara mass assignment.
     */
    protected $fillable = [
        'title',
        'content',
        'slug',
        'user_id',
        'thumbnail',
    ];

    /**
     * Cast otomatis
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Boot method untuk membuat slug otomatis
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title);
            }
        });
    }

    /**
     * Relasi ke User (penulis artikel)
     */
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Menghasilkan excerpt (ringkasan konten)
     */
    public function excerpt($length = 120)
    {
        return Str::limit(strip_tags($this->content), $length);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

}
