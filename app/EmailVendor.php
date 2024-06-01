<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EmailVendor extends Model
{
    protected $table = 'email_vendors';

    protected $fillable = [
        'supplier','email'
    ];
}
