<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    // Mengaktifkan factory pada model untuk pembuatan data uji.
    use HasFactory;

    // Membatasi kolom yang boleh diisi secara mass assignment.
    protected $fillable = [
        'title',
        'content',
    ];
}
