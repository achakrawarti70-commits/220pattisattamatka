<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    use HasFactory;

    protected $fillable = [
        'market_id',
        'result_date',
        'open_panna',
        'jodi',
        'close_panna',
    ];

    public function market()
    {
        return $this->belongsTo(Market::class);
    }
}