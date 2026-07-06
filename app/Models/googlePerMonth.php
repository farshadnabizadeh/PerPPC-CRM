<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class googlePerMonth extends Model
{
    use HasFactory;
    protected $table = 'google_per_month';
    protected $fillable = [
        'date',
        'title',
        'harcama_turk_lirasi',
        'lead_sayisi',
        'lead_maliyeti',
    ];
}
