<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $fillable = [
        'flat_id','bill_category_id','month','amount','status','notes','due_carry_forward'
    ];

    public $timestamps = true;

    protected $casts = [
        'due_carry_forward' => 'decimal:2'
    ];

    public function flat()
    {
        return $this->belongsTo(Flat::class);
    }

    public function category()
    {
        return $this->belongsTo(BillCategory::class, 'bill_category_id');
    }
}
