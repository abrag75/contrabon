<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class smis extends Model
{
    protected $table = 'smis';

    protected $fillable = [
        'id_kontrabon',
        'idsmis',
        'created_at',
        'updated_at'
    ];

    protected $date = [
        'created_at',
        'updated_at'
    ];
}
