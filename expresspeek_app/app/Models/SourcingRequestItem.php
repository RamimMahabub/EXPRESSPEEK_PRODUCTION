<?php

namespace App\Models;

use App\Support\SchemaGuard;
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

    protected static function booted(): void
    {
        static::saving(function (self $item): void {
            $table = $item->getTable();
            $hasQty = SchemaGuard::ensureSourcingRequestItemsColumns();

            if (! $hasQty && array_key_exists('quantity', $item->attributes)) {
                $qty = max((int) $item->attributes['quantity'], 1);
                if ($qty > 1 && filled($item->product_description) && ! str_contains((string) $item->product_description, 'Qty:')) {
                    $item->product_description = rtrim((string) $item->product_description) . " (Qty: {$qty})";
                }
                unset($item->attributes['quantity']);
            }

            $columns = SchemaGuard::columns($table);
            if ($columns !== []) {
                foreach (array_keys($item->attributes) as $attr) {
                    if (! isset($columns[$attr])) {
                        unset($item->attributes[$attr]);
                    }
                }
            }
        });
    }

    public function sourcingRequest()
    {
        return $this->belongsTo(SourcingRequest::class);
    }
}
