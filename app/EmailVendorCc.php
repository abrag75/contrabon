<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EmailVendorCc extends Model
{
    protected $table = 'email_vendor_cc';

    protected $fillable = [
       'email_vendor_id', 'email'
    ];
}
