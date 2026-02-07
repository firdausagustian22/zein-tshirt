<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyStat extends Model
{
    use HasFactory;
    protected $table = 'company_stats';
    protected $fillable = ['label', 'value', 'icon'];
}