<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MetaPerMonth extends Model
{
    use HasFactory;
    protected $table = 'meta_per_months';
    protected $fillable = [
        'date',
        'title',
        'Harcama',
        'lead_sayisi_zoho',
        'lead_sayisi_facebook',
        'lead_maliyeti',
    ];
}
