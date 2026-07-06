<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MetaPerDay extends Model
{
    use HasFactory;
    protected $table = 'meta_per_day';
    protected $fillable = [
        'date',
        'hesap',
        'maliyet',
        'lead_sayisi_zoho',
        'lead_sayisi',
        'Zoho_Meta_Farki',
        'lead_maliyeti',
    ];
}
