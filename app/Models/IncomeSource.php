<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncomeSource extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'is_active',
        'default_pos_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function defaultPos()
    {
        return $this->belongsTo(Pos::class, 'default_pos_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'income_source_id');
    }
}