<?php

namespace App\Http\Controllers;

use App\Media;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;

class MediaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if ($request->image == 'invoice') {
            $formatimage = array("gif","jpeg","jpg","png");
            $file = $request->file('file');
            $extention = $file->getClientOriginalExtension();
            $size = $file->getSize();
            if (in_array($extention, $formatimage)) {
                $height = Image::make($file)->height();
                $width = Image::make($file)->width();
            }           
            $newname = 'invoice'.date('jnyHis',strtotime(date('Y-m-d H:i:s'))).'.'.$extention;
            $folderupload = public_path('file/invoice');
            if (isset($request->id_invoice)) {
                $request->request->add(['invoice_upload' => $newname, 'id_invoice' => $request->id_invoice]);
            }else{
                $request->request->add(['invoice_upload' => $newname]);
            }
            try {
                if (in_array($extention, $formatimage)) {
                    $img = Image::make($file->path());
                    $img->resize($height, $width, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save($folderupload.'/'.$newname);
                }else{
                    $file->move($folderupload, $newname);	
                }
                #$request->request->add(['invoice_upload' => $newname]);
                $data = Media::create($request->all());
            } catch (\Throwable $th) {
                $data = false;
            }
            if ($data == true) {
                return response()->json(['status' => 200, 'newname' => $newname]);
            }else{
                return response()->json(['status' => 304, 'newname' => '']); #not modifield
            }
        }

        if ($request->image == 'pajak') {
            $formatimage = array("gif","jpeg","jpg","png");
            $file = $request->file('file');
            $extention = $file->getClientOriginalExtension();
            $size = $file->getSize();
            if (in_array($extention, $formatimage)) {
                $height = Image::make($file)->height();
                $width = Image::make($file)->width();
            }
            $newname = 'pajak'.date('jnyHis',strtotime(date('Y-m-d H:i:s'))).'.'.$extention;
            $folderupload = public_path('file/pajak');
            try {
                if (in_array($extention, $formatimage)) {
                    $img = Image::make($file->path());
                    $img->resize($height, $width, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save($folderupload.'/'.$newname);
                }else{
                    $file->move($folderupload, $newname);	
                }
                $request->request->add(['pajak_upload' => $newname]);
                $data = Media::create($request->all());
            } catch (\Throwable $th) {
                $data = false;
            }
            if ($data == true) {
                return response()->json(['status' => 200, 'newname' => $newname]);
            }else{
                return response()->json(['status' => 304, 'newname' => '']); #not modifield
            }
        }

        if ($request->image == 'surat_jalan_merah') {
            $formatimage = array("gif","jpeg","jpg","png");
            $file = $request->file('file');
            $extention = $file->getClientOriginalExtension();
            $size = $file->getSize();
            if (in_array($extention, $formatimage)) {
                $height = Image::make($file)->height();
                $width = Image::make($file)->width();
            }
            $newname = 'surat_jalan_merah'.date('jnyHis',strtotime(date('Y-m-d H:i:s'))).'.'.$extention;
            $folderupload = public_path('file/surat_jalan');
            
            try {
                if (in_array($extention, $formatimage)) {
                    $img = Image::make($file->path());
                    $img->resize($height, $width, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save($folderupload.'/'.$newname);
                }else{
                    $file->move($folderupload, $newname);	
                }
                $request->request->add(['surat_jalan_merah_upload' => $newname]);
                $data = Media::create($request->all());
            } catch (\Throwable $th) {
                $data = false;
            }
            if ($data == true) {
                return response()->json(['status' => 200, 'newname' => $newname]);
            }else{
                return response()->json(['status' => 304, 'newname' => '']); #not modifield
            }
        }

        if ($request->image == 'surat_jalan_hijau') {
            $formatimage = array("gif","jpeg","jpg","png");
            $file = $request->file('file');
            $extention = $file->getClientOriginalExtension();
            $size = $file->getSize();
            if (in_array($extention, $formatimage)) {
                $height = Image::make($file)->height();
                $width = Image::make($file)->width();
            }
            $newname = 'surat_jalan_hijau'.date('jnyHis',strtotime(date('Y-m-d H:i:s'))).'.'.$extention;
            $folderupload = public_path('file/surat_jalan');
            
            try {
                if (in_array($extention, $formatimage)) {
                    $img = Image::make($file->path());
                    $img->resize($height, $width, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save($folderupload.'/'.$newname);
                }else{
                    $file->move($folderupload, $newname);	
                }
                $request->request->add(['surat_jalan_hijau_upload' => $newname]);
                $data = Media::create($request->all());
            } catch (\Throwable $th) {
                $data = false;
            }
            if ($data == true) {
                return response()->json(['status' => 200, 'newname' => $newname]);
            }else{
                return response()->json(['status' => 304, 'newname' => '']); #not modifield
            }
        }

        if ($request->image == 'copy_po') {
            $file = $request->file('file');
            $formatimage = array("gif","jpeg","jpg","png");
            $extention = $file->getClientOriginalExtension();
            $size = $file->getSize();
            if (in_array($extention, $formatimage)) {
                $height = Image::make($file)->height();
                $width = Image::make($file)->width();
            }
            $newname = 'copy_po'.date('jnyHis',strtotime(date('Y-m-d H:i:s'))).'.'.$extention;
            $folderupload = public_path('file/copy_po');
            
            try {
                if (in_array($extention, $formatimage)) {
                    $img = Image::make($file->path());
                    $img->resize($height, $width, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save($folderupload.'/'.$newname);
                }else{
                    $file->move($folderupload, $newname);	
                }
                $request->request->add(['copy_po_upload' => $newname]);
                $data = Media::create($request->all());
            } catch (\Throwable $th) {
                $data = false;
            }
            if ($data == true) {
                return response()->json(['status' => 200, 'newname' => $newname]);
            }else{
                return response()->json(['status' => 304, 'newname' => '']); #not modifield
            }
        }

        if ($request->image == 'surat_jalan_asli') {
            $file = $request->file('file');
            $formatimage = array("gif","jpeg","jpg","png");
            $extention = $file->getClientOriginalExtension();
            $size = $file->getSize();
            if (in_array($extention, $formatimage)) {
                $height = Image::make($file)->height();
                $width = Image::make($file)->width();
            }
            $newname = 'surat_jalan_asli'.date('jnyHis',strtotime(date('Y-m-d H:i:s'))).'.'.$extention;
            $folderupload = public_path('file/surat_jalan');
            
            try {
                if (in_array($extention, $formatimage)) {
                    $img = Image::make($file->path());
                    $img->resize($height, $width, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save($folderupload.'/'.$newname);
                }else{
                    $file->move($folderupload, $newname);	
                }
                $request->request->add(['surat_jalan_asli_upload' => $newname]);
                $data = Media::create($request->all());
            } catch (\Throwable $th) {
                $data = false;
            }
            if ($data == true) {
                return response()->json(['status' => 200, 'newname' => $newname]);
            }else{
                return response()->json(['status' => 304, 'newname' => '']); #not modifield
            }
        }

        if ($request->image == 'btb') {
            $file = $request->file('file');
            $formatimage = array("gif","jpeg","jpg","png");
            $extention = $file->getClientOriginalExtension();
            $size = $file->getSize();
            if (in_array($extention, $formatimage)) {
                $height = Image::make($file)->height();
                $width = Image::make($file)->width();
            }
            $newname = 'btb'.date('jnyHis',strtotime(date('Y-m-d H:i:s'))).'.'.$extention;
            $folderupload = public_path('file/btb');
            
            try {
                if (in_array($extention, $formatimage)) {
                    $img = Image::make($file->path());
                    $img->resize($height, $width, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save($folderupload.'/'.$newname);
                }else{
                    $file->move($folderupload, $newname);	
                }
                $request->request->add(['btb_hijau_upload' => $newname]);
                $data = Media::create($request->all());
            } catch (\Throwable $th) {
                $data = false;
            }
            if ($data == true) {
                return response()->json(['status' => 200, 'newname' => $newname]);
            }else{
                return response()->json(['status' => 304, 'newname' => '']); #not modifield
            }
        }

        if ($request->image == 'copy_po_manual') {
            $formatimage = array("gif","jpeg","jpg","png");
            $file = $request->file('file');
            $extention = $file->getClientOriginalExtension();
            $size = $file->getSize();
            if (in_array($extention, $formatimage)) {
                $height = Image::make($file)->height();
                $width = Image::make($file)->width();
            }
            $newname = 'copy_po_manual'.date('jnyHis',strtotime(date('Y-m-d H:i:s'))).'.'.$extention;
            $folderupload = public_path('file/copy_po');
            
            try {
                if (in_array($extention, $formatimage)) {
                    $img = Image::make($file->path());
                    $img->resize($height, $width, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save($folderupload.'/'.$newname);
                }else{
                    $file->move($folderupload, $newname);	
                }
                $request->request->add(['copy_po_manual_upload' => $newname]);
                $data = Media::create($request->all());
            } catch (\Throwable $th) {
                $data = false;
            }
            if ($data == true) {
                return response()->json(['status' => 200, 'newname' => $newname]);
            }else{
                return response()->json(['status' => 304, 'newname' => '']); #not modifield
            }
        }

        if ($request->image == 'tanda_terima') {
            $file = $request->file('file');
            $formatimage = array("gif","jpeg","jpg","png");
            $extention = $file->getClientOriginalExtension();
            $size = $file->getSize();
            if (in_array($extention, $formatimage)) {
                $height = Image::make($file)->height();
                $width = Image::make($file)->width();
            }
            $newname = 'tanda_terima'.date('jnyHis',strtotime(date('Y-m-d H:i:s'))).'.'.$extention;
            $folderupload = public_path('file/tanda_terima');
            
            try {
                if (in_array($extention, $formatimage)) {
                    $img = Image::make($file->path());
                    $img->resize($height, $width, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save($folderupload.'/'.$newname);
                }else{
                    $file->move($folderupload, $newname);	
                }
                $request->request->add(['tanda_terima_upload' => $newname]);
                $data = Media::create($request->all());
            } catch (\Throwable $th) {
                $data = false;
            }
            if ($data == true) {
                return response()->json(['status' => 200, 'newname' => $newname]);
            }else{
                return response()->json(['status' => 304, 'newname' => '']); #not modifield
            }
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Media  $media
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request)
    {
        if ($request->name == 'invoice') {
            $data = Media::where('id_invoice', $request->id)->whereNotNull('invoice_upload')->get();
            $path = public_path('file\invoice');
            $dirpath = url('file\invoice');
            $dataarray = array();
            foreach ($data as $key => $value) {
                $file = $path.'/'.$value->invoice_upload;
                $size = filesize($file);
                $dataarray[] = array(
                    'id' => $value->id,
                    'name' => $value->invoice_upload,
                    'path' => $dirpath.'/'.$value->invoice_upload,
                    'size' => $size);
            }
        }elseif ($request->name == 'pajak') {
            $data = Media::where('id_invoice', $request->id)->whereNotNull('pajak_upload')->get();
            $path = public_path('file\pajak');
            $dirpath = url('file\pajak');
            $dataarray = array();
            foreach ($data as $key => $value) {
                $file = $path.'/'.$value->pajak_upload;
                $size = filesize($file);
                $dataarray[] = array(
                    'id' => $value->id,
                    'name' => $value->pajak_upload,
                    'path' => $dirpath.'/'.$value->pajak_upload,
                    'size' => $size);
            }
        }elseif ($request->name == 'surat_jalan_merah') {
            $data = Media::where('id_invoice', $request->id)->whereNotNull('surat_jalan_merah_upload')->get();
            $path = public_path('file\surat_jalan');
            $dirpath = url('file\surat_jalan');
            $dataarray = array();
            foreach ($data as $key => $value) {
                $file = $path.'/'.$value->surat_jalan_merah_upload;
                $size = filesize($file);
                $dataarray[] = array(
                    'id' => $value->id,
                    'name' => $value->surat_jalan_merah_upload,
                    'path' => $dirpath.'/'.$value->surat_jalan_merah_upload,
                    'size' => $size);
            }
        }elseif ($request->name == 'surat_jalan_hijau') {
            $data = Media::where('id_invoice', $request->id)->whereNotNull('surat_jalan_hijau_upload')->get();
            $path = public_path('file\surat_jalan');
            $dirpath = url('file\surat_jalan');
            $dataarray = array();
            foreach ($data as $key => $value) {
                $file = $path.'/'.$value->surat_jalan_hijau_upload;
                $size = filesize($file);
                $dataarray[] = array(
                    'id' => $value->id,
                    'name' => $value->surat_jalan_hijau_upload,
                    'path' => $dirpath.'/'.$value->surat_jalan_hijau_upload,
                    'size' => $size);
            }
        }elseif ($request->name == 'copy_po') {
            $data = Media::where('id_invoice', $request->id)->whereNotNull('copy_po_upload')->get();
            $path = public_path('file\copy_po');
            $dirpath = url('file\copy_po');
            $dataarray = array();
            foreach ($data as $key => $value) {
                $file = $path.'/'.$value->copy_po_upload;
                $size = filesize($file);
                $dataarray[] = array(
                    'id' => $value->id,
                    'name' => $value->copy_po_upload,
                    'path' => $dirpath.'/'.$value->copy_po_upload,
                    'size' => $size);
            }
        }elseif ($request->name == 'surat_jalan_asli') {
            $data = Media::where('id_invoice', $request->id)->whereNotNull('surat_jalan_asli_upload')->get();
            $path = public_path('file\surat_jalan');
            $dirpath = url('file\surat_jalan');
            $dataarray = array();
            foreach ($data as $key => $value) {
                $file = $path.'/'.$value->surat_jalan_asli_upload;
                $size = filesize($file);
                $dataarray[] = array(
                    'id' => $value->id,
                    'name' => $value->surat_jalan_asli_upload,
                    'path' => $dirpath.'/'.$value->surat_jalan_asli_upload,
                    'size' => $size);
            }
        }elseif ($request->name == 'btb') {
            $data = Media::where('id_invoice', $request->id)->whereNotNull('btb_hijau_upload')->get();
            $path = public_path('file\btb');
            $dirpath = url('file\btb');
            $dataarray = array();
            foreach ($data as $key => $value) {
                $file = $path.'/'.$value->btb_hijau_upload;
                $size = filesize($file);
                $dataarray[] = array(
                    'id' => $value->id,
                    'name' => $value->btb_hijau_upload,
                    'path' => $dirpath.'/'.$value->btb_hijau_upload,
                    'size' => $size);
            }
        }elseif ($request->name == 'copy_po_manual') {
            $data = Media::where('id_invoice', $request->id)->whereNotNull('copy_po_manual_upload')->get();
            $path = public_path('file\copy_po');
            $dirpath = url('file\copy_po');
            $dataarray = array();
            foreach ($data as $key => $value) {
                $file = $path.'/'.$value->copy_po_manual_upload;
                $size = filesize($file);
                $dataarray[] = array(
                    'id' => $value->id,
                    'name' => $value->copy_po_manual_upload,
                    'path' => $dirpath.'/'.$value->copy_po_manual_upload,
                    'size' => $size);
            }
        }elseif ($request->name == 'tanda_terima') {
            $data = Media::where('id_invoice', $request->id)->whereNotNull('tanda_terima_upload')->get();
            $path = public_path('file\tanda_terima');
            $dirpath = url('file\tanda_terima');
            $dataarray = array();
            foreach ($data as $key => $value) {
                $file = $path.'/'.$value->tanda_terima_upload;
                $size = filesize($file);
                $dataarray[] = array(
                    'id' => $value->id,
                    'name' => $value->tanda_terima_upload,
                    'path' => $dirpath.'/'.$value->tanda_terima_upload,
                    'size' => $size);
            }
        }

        return response()->json($dataarray);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Media  $media
     * @return \Illuminate\Http\Response
     */
    public function edit(Media $media)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Media  $media
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Media $media)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Media  $media
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        if ($request->jenis == 'invoice') {
           $delete = Media::where('invoice_upload',$request->name)->delete();
           if ($delete == true) {
               $respon = unlink(public_path('file/invoice/'.$request->name));
           }
           $cekdokumen = Media::where('id_invoice', $request->id_invoice)->whereNotNull('invoice_upload')->count();
        }elseif ($request->jenis == 'pajak') {
            $delete = Media::where('pajak_upload',$request->name)->delete();
            if ($delete == true) {
                $respon = unlink(public_path('file/pajak/'.$request->name));
            }
            $cekdokumen = Media::where('id_invoice', $request->id_invoice)->whereNotNull('pajak_upload')->count();
        }elseif ($request->jenis == 'surat_jalan_merah') {
            $delete = Media::where('surat_jalan_merah_upload',$request->name)->delete();
            if ($delete == true) {
                $respon = unlink(public_path('file/surat_jalan/'.$request->name));
            }
            $cekdokumen = Media::where('id_invoice', $request->id_invoice)->whereNotNull('surat_jalan_merah_upload')->count();
        }elseif ($request->jenis == 'surat_jalan_hijau') {
            $delete = Media::where('surat_jalan_hijau_upload',$request->name)->delete();
            if ($delete == true) {
                $respon = unlink(public_path('file/surat_jalan/'.$request->name));
            }
            $cekdokumen = Media::where('id_invoice', $request->id_invoice)->whereNotNull('surat_jalan_hijau_upload')->count();
        }elseif ($request->jenis == 'copy_po') {
            $delete = Media::where('copy_po_upload',$request->name)->delete();
            if ($delete == true) {
                $respon = unlink(public_path('file/copy_po/'.$request->name));
            }
            $cekdokumen = Media::where('id_invoice', $request->id_invoice)->whereNotNull('copy_po_upload')->count();
        }elseif ($request->jenis == 'surat_jalan_asli') {
            $delete = Media::where('surat_jalan_asli_upload',$request->name)->delete();
            if ($delete == true) {
                $respon = unlink(public_path('file/surat_jalan/'.$request->name));
            }
            $cekdokumen = Media::where('id_invoice', $request->id_invoice)->whereNotNull('surat_jalan_asli_upload')->count();
        }elseif ($request->jenis == 'btb') {
            $delete = Media::where('btb_hijau_upload',$request->name)->delete();
            if ($delete == true) {
                $respon = unlink(public_path('file/btb/'.$request->name));
            }
            $cekdokumen = Media::where('id_invoice', $request->id_invoice)->whereNotNull('btb_hijau_upload')->count();
        }elseif ($request->jenis == 'copy_po_manual') {
            $delete = Media::where('copy_po_manual_upload',$request->name)->delete();
            if ($delete == true) {
                $respon = unlink(public_path('file/copy_po/'.$request->name));
            }
            $cekdokumen = Media::where('id_invoice', $request->id_invoice)->whereNotNull('copy_po_manual_upload')->count();
        }elseif ($request->jenis == 'tanda_terima') {
            $delete = Media::where('tanda_terima_upload',$request->name)->delete();
            if ($delete == true) {
                $respon = unlink(public_path('file/tanda_terima/'.$request->name));
            }
            $cekdokumen = Media::where('id_invoice', $request->id_invoice)->whereNotNull('tanda_terima_upload')->count();
        }
        if ($cekdokumen > 0) {
            $flagdok = '1';
        }else{
            $flagdok = '0';
        }
        if ($respon == true) {
            return response()->json(['status' => 200, 'flagdok' => $flagdok]);
        }else{
            return response()->json(['status' => 500]);
        }
    }
}
