<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CVItem extends Model
{
    use HasFactory;

    // Specify the table (optional if Laravel naming matches)
    protected $table = 'cv_items';

    // Mass assignable fields
    protected $fillable = [
        'section',
        'title',
        'content',
    ];
}
