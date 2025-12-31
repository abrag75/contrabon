<?php

namespace App\Http\Controllers\Finance;

use Carbon\Carbon;
use App\EmailVendor;
use App\Helper\ContrabonHelper;
use App\PiutangList;
use App\Jobs\GenerateARJob;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class PiutangController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $listpiutang = PiutangList::query();

            $companygroupid = (clone $listpiutang)->pluck('companyidgroup')->unique();
            $companyid = (clone $listpiutang)->pluck('companyid')->unique();
            $area = (clone $listpiutang)->pluck('area')->unique();
            $arno = (clone $listpiutang)->pluck('arno')->unique();
            $invoiceno = (clone $listpiutang)->pluck('invoiceno')->unique();
            $ardate = (clone $listpiutang)->pluck('ardate')->unique();
            $duedate = (clone $listpiutang)->pluck('duedate')->unique();
            $isblacklist = (clone $listpiutang)->pluck('isblacklist')->unique();

            if($request->filled('filterdate') && $request->filterdate != 'all') {
                $filter = Carbon::parse(str_replace('/','-',$request->filterdate));
                #$startDate = $filter->format('Y-m-d');
                #$filterdate = $filter->addDays(8)->format('Y-m-d');
                #$listpiutang->whereBetween('duedate', [$startDate, $filterdate]);
                $listpiutang->where('duedate',"<=", $filter);
            }

            if($request->filled('companygroupid') && $request->companygroupid != 'all') {
                $listpiutang->where('companygroupid', $request->companygroupid);
            }

            if($request->filled('companyid') && $request->companyid != 'all') {
                $listpiutang->where('companyid', $request->companyid);
            }

            if($request->filled('area') && $request->area != 'all') {
                $listpiutang->where('area', $request->area);
            }

            if($request->filled('arno') && $request->arno != 'all') {
                $listpiutang->where('arno', $request->arno);
            }

            if($request->filled('invoiceno') && $request->invoiceno != 'all') {
                $listpiutang->where('invoiceno', $request->invoiceno);
            }

            if($request->filled('date') && $request->date != 'all') {
                $listpiutang->where('date', $request->date);
            }

            if($request->filled('duedate') && $request->duedate != 'all') {
                $listpiutang->where('duedate', $request->duedate);
            }

            if($request->filled('isblacklist') && $request->isblacklist != 'all') {
                $listpiutang->where('isblacklist', $request->isblacklist);
            }

            return DataTables::of($listpiutang)->with([
                'companygroupid' => $companygroupid,
                'companyid' => $companyid,
                'area' => $area,
                'arno' => $arno,
                'invoiceno' => $invoiceno,
                'ardate' => $ardate,
                'duedate' => $duedate,
                'isblacklist' => $isblacklist
            ])
                ->addColumn('id', function ($row) {
                    return $row->id;
                })
                ->editColumn('aramount', function ($row) {
                    return number_format($row->aramount,0, ',', '.');
                })->filterColumn('aramount', function($query, $keyword){
                    $query->whereRaw('aramount like ?', ["%$keyword%"]);
                })
                ->editColumn('amount', function ($row) {
                    return number_format($row->amount,0, ',', '.');
                })->filterColumn('amount', function($query, $keyword){
                    $query->whereRaw('amount like ?', ["%$keyword%"]);
                })
                ->addColumn('action', function ($row) {
                    return '
                    <div class="btn-group">
                        <button type="button" class="btn btn-xs btn-success btn-send-email"><i class="fa fa-send"></i> Kirim Email</button>
                    </div>
                    ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('finance.piutang.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $sync = PiutangList::syncronize();
        if ($sync == 200) {
            $message = 'Syncronize Berhasil';
        }else {
            $message = 'Syncronize Gagal';
        }

        return response()->json(['message' => [$message]], $sync);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validate = Validator::make($request->all(), [
            'ids' => 'required',
        ],[
            'ids.required' => 'Pilih data terlebih dahulu',
        ]);

        if ($validate->fails()) {
            return response()->json(['messages' => $validate->errors()], 422);
        }

        $ids = json_decode($request->ids, true) ?? [];
        $piutangList = PiutangList::select('id','isblacklist')->whereIn('id', $ids)->get();
        $datablacklist = [];
        DB::beginTransaction();
        try {
            foreach ($piutangList as $key => $value) {
                if ($value->isblacklist == 0) {
                    $datablacklist[] = [
                        'id' => $value->id,
                        'isblacklist' => 1
                    ];
                }else{
                    $datablacklist[] = [
                        'id' => $value->id,
                        'isblacklist' => 0
                    ];
                }
            }
            foreach ($datablacklist as $i => $item) {
                PiutangList::find($item['id'])->update(['isblacklist' => $item['isblacklist']]);
            }
            DB::commit();
            $status = 200;
            $message = 'Data berhasil di Update';
        } catch (\Throwable $th) {
            ContrabonHelper::LogSave($th);
            DB::rollBack();
            $status = 500;
            $message = 'Data gagal di Update';
        }

        return response()->json(['messages' => $message], $status);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function sendEmails(Request $request) {
        $validate = Validator::make($request->all(), [
            'ids' => 'required',
        ],[
            'ids.required' => 'Pilih data terlebih dahulu',
        ]);

        if ($validate->fails()) {
            return response()->json(['messages' => $validate->errors()], 422);
        }

        $ids = json_decode($request->ids, true) ?? [];
        $companyIds = PiutangList::whereIn('id', $ids)->pluck('companyid')->unique();
        $vendors = EmailVendor::whereIn('companyid', $companyIds)->get();
        if ($vendors->count() > 0) {
            foreach ($vendors as $key => $value) {
                GenerateARJob::dispatch($ids, $value->companyid, $value->email);
            }
        }

        return response()->json(['message' => ['Email dalam pengiriman']], 200);
    }
}
