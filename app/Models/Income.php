<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Income extends Model
{
    use SoftDeletes;

    // Biała lista - pozwala na masowy zapis
    protected $fillable = [
        'user_id',
        'contractor_id',
        'category_id',
        'sale_date',
        'document_number',
        'total_amount',
        'description'
    ];

    // Relacje do innych tabel
    public function user() { return $this->belongsTo(User::class); }
    public function contractor() { return $this->belongsTo(Contractor::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function items() { return $this->hasMany(IncomeItem::class); }
}
