<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = [
        'id_kontrabon',
        'id_invoice',
        'invoice_upload',
        'pajak_upload',
        'surat_jalan_merah_upload',
        'surat_jalan_hijau_upload',
        'copy_po_upload',
        'surat_jalan_asli_upload',
        'btb_hijau_upload',
        'copy_po_manual_upload',
        'tanda_terima_upload',
        'created_at',
        'updated_at'
    ];

    protected $date = [
        'created_at',
        'updated_at'
    ];
}