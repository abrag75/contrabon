<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Log_activityinvoice extends Model
{
    protected $table = 'log_activityinvoice';

    protected $fillable = [
        'id_kontrabon',
        'id_invoice',
        'from',
        'to'];
}
