<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Station extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'logo',
        'category_id',
        'stream_url',
        'popular',
        'activo'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
