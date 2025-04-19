<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Kontrabon extends Model
{
    protected $table = 'kontrabon';

    protected $fillable = [
        'id',
        'no_kontrabon',
        'tanggal',
        'runningid',
        'jenis',
        'supplier_code',
        'supplier',
        'jumlah_tagihan',
        'tanggal_bayar',
        'tanggal_bayar2',
        'tanggal_bayar3',
        'nominal',
        'nominal2',
        'nominal3',
        'ket_tanggal_bayar',
        'status',
        'id_divisi',
        'totaldocument',
        'note',
        'note_email',
        'remarks',
        'idsmis',
        'tanggal_lunas',
        'created_at'];
    
    public const JENIS = [
        'RM'        => 'Ekpedisi',
        'supplier'  => 'Supplier', 
        'po'        => 'Po Manual', 
        'exim'      => 'Exim'
    ];

    #relasi ke divisi
    public function divisi()
    {
        return $this->hasOne(Divisi::class, 'id','id_divisi');
    }

    public function trace_kontrabon()
    {
        return $this->hasMany(TraceKontrabon::class, 'id_kontrabon','id');
    }

    public function invoice()
    {
        return $this->hasMany(Invoice::class, 'id_kontrabon','id');
    }

    public function smis()
    {
        return $this->hasMany(smis::class, 'id_kontrabon','id');
    }

    public function additional()
    {
        return $this->hasMany(Addition::class, 'id_kontrabon','id');
    }
}
