<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Trackingkontrabon extends Model
{
    protected $fillable = [
        'id_kontrabon',
        'deskripsi',
        'divisi',
        'status'];

    #relasi ke kontrabon
    public function kontrabon()
    {
        return $this->hasOne(kontrabon::class, 'id','id_kontrabon');
    }

    #relasi ke divisi
    public function namadivisi()
    {
        return $this->hasOne(Divisi::class, 'id','divisi');
    }
}
