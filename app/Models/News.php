<?php

namespace App\Models;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content', 
        'image',
        'status',
        'user_id'
    ];

   // Method untuk auto-generate slug
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($news) {
            if (empty($news->slug)) {
                $news->slug = Str::slug($news->title);
                
                // Handle duplicate slugs
                $count = News::where('slug', 'LIKE', $news->slug . '%')->count();
                if ($count > 0) {
                    $news->slug .= '-' . ($count + 1);
                }
            }
        });

        static::updating(function ($news) {
            if ($news->isDirty('title')) {
                $news->slug = Str::slug($news->title);
                
                // Handle duplicate slugs
                $count = News::where('slug', 'LIKE', $news->slug . '%')
                    ->where('id', '!=', $news->id)
                    ->count();
                if ($count > 0) {
                    $news->slug .= '-' . ($count + 1);
                }
            }
        });
    }

    // Relasi dengan user (jika belum ada)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Route binding untuk menggunakan slug
    public function getRouteKeyName()
    {
        return 'slug'; // Ubah dari default 'id' ke 'slug'
    }
}