<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Nama tabel di database biasanya 'categories'
    protected $table = 'categories';
    
    // Field yang boleh diisi
    protected $fillable = ['name'];
}