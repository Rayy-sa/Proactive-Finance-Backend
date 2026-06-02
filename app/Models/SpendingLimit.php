<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpendingLimit extends Model
{
    /** @use HasFactory<\Database\Factories\SpendingLimitFactory> */
    use HasFactory;

    protected $guarded = [];
}
