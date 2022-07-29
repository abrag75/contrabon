<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'id_kontrabon',
        'no_invoice',
        'divisi_from',
        'tgl_from',
        'divisi_to',
        'tgl_to',
        'invoice_upload',
        'pajak_upload',
        'surat_jalan_merah_upload',
        'surat_jalan_hijau_upload',
        'copy_po_upload',
        'btb_hijau_upload',
        'surat_jalan_asli_upload',
        'copy_po_manual_upload',
        'tanda_terima_upload',
        'status_invoice',
        'status_bayar',
        'tgl_faktur',
        'nominal_invoice',
        'waktu_pembayaran',
        'flag_acc',
        'flag_split'];

    protected $date = [
        'tgl_from',
        'tgl_to'];

    #relasi ke kontrabon
    public function kontrabon()
    {
        return $this->hasOne(Kontrabon::class, 'id','id_kontrabon');
    }

    public function loginvoice()
    {
        return $this->belongsTo(loginvoice::class, 'id','id_invoice');
    }
}
