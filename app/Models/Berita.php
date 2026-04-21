<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use HasFactory;
    protected $table = 'berita';
    protected $fillable = [
        'title',
        'slug',
        'content',
        'image',
        'category_id',
        'user_id',
    ];

    public function kategori()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function penulis()
    {
        return $this->belongsTo(User::class);
    }
}
