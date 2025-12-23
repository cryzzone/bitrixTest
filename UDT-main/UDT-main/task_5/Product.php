<?php

namespace App\Models;

// Код для Laravel проекта. Не запускать отдельно.
if (!class_exists('Illuminate\Database\Eloquent\Model')) {
    exit('Этот файл предназначен для Laravel проекта');
}

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'art',
        'price',
        'quantity'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'quantity' => 'integer'
    ];
}