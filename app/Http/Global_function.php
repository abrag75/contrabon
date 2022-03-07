<?php

namespace App\Http;

class Global_function
{
	#Function untuk notifikasi
	public static function notifikasi($data, $status, $msg)
	{
	    if ($data == true) {
	        $notif = 'success';
	        $pesan = $msg.' sudah berhasil di '.$status;
	    }else{
	        $notif = 'failed';
	        $pesan = $msg.' gagal di '.$status;
	    }
	    $notifikasi['notif'] = $notif;
	    $notifikasi['pesan'] = $pesan;
	    return $notifikasi;
	}
}