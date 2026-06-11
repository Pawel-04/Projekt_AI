<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'contractor_id', 'category_id', 'expense_date',
        'document_number', 'amount', 'description'
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function contractor() { return $this->belongsTo(Contractor::class); }
    public function category() { return $this->belongsTo(Category::class); }
}
