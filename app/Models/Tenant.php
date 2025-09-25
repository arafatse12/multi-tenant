<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $fillable = ['name','contact','email','building_id'];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }
}
