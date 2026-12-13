<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SourcingRequestItem extends Model
{
    protected $fillable = [
        'sourcing_request_id',
        'product_description',
        'quantity',
        'product_link',
        'product_image',
        'status',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
        ];
    }

    public function sourcingRequest()
    {
        return $this->belongsTo(SourcingRequest::class);
    }
}
