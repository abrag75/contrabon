<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class loginvoice extends Model
{
    protected $table = 'loginvoice';

    protected $fillable = ['id_invoice', 'id_divisi'];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'id','id_invoice');
    }
}
