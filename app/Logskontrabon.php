<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Logskontrabon extends Model
{
    protected $table = 'logskontrabon';

    protected $fillable = [
        'id',
        'no_kontrabon',
        'deskripsi',
        'id_divisi'];

    #relasi ke divisi
    public function divisi()
    {
        return $this->hasOne(Divisi::class, 'id','id_divisi');
    }
}
