<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TraceKontrabon extends Model
{
    protected $table = 'trace_kontrabon';

    protected $fillable = [
        'id_kontrabon',
        'id_divisi'];
}
