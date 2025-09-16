<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Market extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'result_time',
        'is_active',
        'sort_order',
    ];

    public function results()
    {
        return $this->hasMany(Result::class);
    }
}