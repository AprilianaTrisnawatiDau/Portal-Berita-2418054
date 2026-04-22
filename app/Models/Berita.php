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

    // Mutator untuk membersihkan konten dari atribut editor
    protected function setContentAttribute($value)
    {
        // Menghapus data-path-to-node dan data-index-in-node dari HTML
        $cleaned = preg_replace('/\s*data-path-to-node="[^"]*"/', '', $value);
        $cleaned = preg_replace('/\s*data-index-in-node="[^"]*"/', '', $cleaned);
        
        $this->attributes['content'] = $cleaned;
    }

    public function kategori()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function penulis()
    {
        return $this->belongsTo(User::class);
    }
}
