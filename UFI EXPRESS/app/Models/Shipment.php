<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function carrier()
    {
        return $this->belongsTo(Carrier::class);
    }

    public function rateType()
    {
        return $this->belongsTo(RateType::class);
    }
}
