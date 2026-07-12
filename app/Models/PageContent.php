<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageContent extends Model
{
    use HasFactory;

    protected $table = 'page_contents';

    protected $fillable = [
        'page',
        'category',
        'title',
        'subtitle',
        'content',
        'image',
        'extra_1',
        'extra_2',
        'order',
        'status',
        'user_id'
    ];

    /**
     * Get the user who created/uploaded this content.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
