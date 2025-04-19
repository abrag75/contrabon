<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Rasio extends Model
{
    protected $table = 'ratioes';

    protected $fillable = [
        'invoice_id', 'delivery_id', 'no_sj', 'total_invoice', 'weight', 'bill_total', 'cost_ratio'
    ];

    public function delivery()
    {
        return $this->belongsTo(DeliveryDistributor::class, 'delivery_id');
    }
}
