<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alkohol extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_minuman',
        'kadar',
        'stok'
    ];
}
