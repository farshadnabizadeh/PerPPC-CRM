<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RefreshModel extends Model
{
    use HasFactory;
    protected $table="refreshtoken";
    protected $fillable = [
        'access_token',
        'api_domain',
        'token_type',
        'expires_in',
    ];
}
