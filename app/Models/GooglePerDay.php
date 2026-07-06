<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GooglePerDay extends Model
{
    use HasFactory;
    protected $table = 'google_per_days';
    protected $fillable = [
        'date',
        'hesap',
        'maliyet',
        'lead_sayisi',
        'lead_maliyeti',
    ];
}
