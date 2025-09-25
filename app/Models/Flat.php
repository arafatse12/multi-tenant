<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flat extends Model
{
    protected $fillable = ['building_id','flat_number','owner_name','owner_contact','owner_email'];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }
}
