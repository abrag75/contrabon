<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Addition extends Model
{
    protected $table = 'addition';

    protected $fillable = [
        'id_kontrabon','keterangan','nominal_addition','nik','param_regex'
    ];

    protected $date = ['created_at','updated_at'];
}
