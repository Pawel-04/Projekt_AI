<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contractor extends Model
{
    protected $fillable = ['user_id', 'full_name', 'tax_id', 'address', 'phone', 'email'];

    public function user() { return $this->belongsTo(User::class); }
    public function incomes() { return $this->hasMany(Income::class); }
    public function expenses() { return $this->hasMany(Expense::class); }
}
