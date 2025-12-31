<?php

namespace App;

use App\EmailVendorCc;
use Illuminate\Database\Eloquent\Model;

class EmailVendor extends Model
{
    protected $table = 'email_vendors';

    protected $fillable = [
        'companyid','supplier','email'
    ];

    public function ccEmail()
    {
        return $this->hasMany(EmailVendorCc::class, 'email_vendor_id','id');
    }
}
