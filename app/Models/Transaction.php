<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // ADD THIS LINE
    protected $fillable = ['title', 'type', 'amount', 'category_id', 'date'];

    protected $casts = [
        'date' => 'date',
    ];

    // Relationship: Transaction belongs to Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}