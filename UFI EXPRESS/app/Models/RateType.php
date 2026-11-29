<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RateType extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function carrier()
    {
        return $this->belongsTo(Carrier::class);
    }
}
