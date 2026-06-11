<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncomeItem extends Model
{
    protected $fillable = ['income_id', 'name', 'quantity', 'unit_price'];

    public function income() { return $this->belongsTo(Income::class); }
}
