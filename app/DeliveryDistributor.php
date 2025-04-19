<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DeliveryDistributor extends Model
{
    protected $table = 'delivery_distributors';

    protected $fillable = [
        'company_id','unit_id', 'distributor_id','price','rate','note'
    ];

    public function expedition()
    {
        return $this->belongsTo(Companies::class, 'company_id');
    }

    public function distributor()
    {
        return $this->belongsTo(Companies::class, 'distributor_id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }
}
