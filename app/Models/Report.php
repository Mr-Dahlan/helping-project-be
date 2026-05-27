<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_date',
        'total_income',
        'total_transactions',
    ];

    protected function casts(): array
    {
        return [
            'report_date' => 'date',
            'total_income' => 'decimal:2',
            'total_transactions' => 'integer',
        ];
    }
}