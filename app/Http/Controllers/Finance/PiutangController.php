<?php

namespace App\Http\Controllers\Finance;

use Carbon\Carbon;
use App\EmailVendor;
use App\PiutangList;
use App\Helper\Excel;
use App\Jobs\GenerateARJob;
use Illuminate\Http\Request;
use App\Export\PiutangExport;
use App\Helper\ContrabonHelper;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class PiutangController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        abort_if(Gate::denies('menu_arlist'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $listpiutang = PiutangList::where('status',0);

            if($request->filled('filterdate') && $request->filterdate != null) {
                $filter = Carbon::parse(str_replace('/','-',$request->filterdate));
                $listpiutang->where('duedate',"<=", $filter);
            }

            $companygroupid = (clone $listpiutang)->pluck('companyidgroup')->unique();
            $companyid = (clone $listpiutang)->pluck('companyid')->unique();
            $area = (clone $listpiutang)->pluck('area')->unique();
            $arno = (clone $listpiutang)->pluck('arno')->unique();
            $invoiceno = (clone $listpiutang)->pluck('invoiceno')->unique();
            $ardate = (clone $listpiutang)->pluck('ardate')->unique();
            $duedate = (clone $listpiutang)->pluck('duedate')->unique();
            $isblacklist = (clone $listpiutang)->pluck('isblacklist')->unique();

            if($request->filled('companygroupid') && $request->companygroupid != null) {
                $listpiutang->where('companyidgroup', $request->companygroupid);
            }

            if($request->filled('companyid') && $request->companyid != null) {
                $listpiutang->where('companyid', $request->companyid);
            }

            if($request->filled('area') && $request->area != null) {
                $listpiutang->where('area', $request->area);
            }

            if($request->filled('arno') && $request->arno != null) {
                $listpiutang->where('arno', $request->arno);
            }

            if($request->filled('invoiceno') && $request->invoiceno != null) {
                $listpiutang->where('invoiceno', $request->invoiceno);
            }

            if($request->filled('date') && $request->date != null) {
                $listpiutang->where('date', $request->date);
            }

            if($request->filled('duedate') && $request->duedate != null) {
                $listpiutang->where('duedate', $request->duedate);
            }

            if($request->filled('isblacklist') && $request->isblacklist != null) {
                $listpiutang->where('isblacklist', $request->isblacklist);
            }

            $listpiutang = $listpiutang->orderBy('duedate', 'asc');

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
        abort_if(Gate::denies('create_arlist'), Response::HTTP_FORBIDDEN, '403 Forbidden');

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
        abort_if(Gate::denies('menu_arlist'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $filterDate = Carbon::parse(str_replace('/','-',$request->filterdate));
        $groupid = $request->companygroupid;
        $companyid = $request->companyid;
        $area = $request->area;
        $arno = $request->arno;
        $invoiceno = $request->invoiceno;
        $ardate = $request->ardate;
        $duedate = $request->duedate;
        $isblacklist = $request->isblacklist;

        $data = PiutangList::select('companyidgroup', 'companyid','company','area','arno','invoiceno','ardate','duedate','aramount','amount','isblacklist')
        ->orderby('duedate', 'asc');

        if($request->filled('filterdate') && $filterDate != '') {
            $data->where('duedate',"<=", $filterDate);
        }

        if($request->filled('companygroupid') && $groupid != 'all') {
            $data->where('companyidgroup', $groupid);
        }

        if($request->filled('companyid') && $companyid != 'all') {
            $data->where('companyid', $companyid);
        }

        if($request->filled('area') && $area != 'all') {
            $data->where('area', $area);
        }

        if($request->filled('arno') && $arno != 'all') {
            $data->where('arno', $arno);
        }

        if($request->filled('invoiceno') && $invoiceno != 'all') {
            $data->where('invoiceno', $invoiceno);
        }

        if($request->filled('ardate') && $ardate != 'all') {
            $data->where('ardate', $ardate);
        }

        if($request->filled('duedate') && $duedate != 'all') {
            $data->where('duedate', $duedate);
        }

        if($request->filled('isblacklist') && $isblacklist != 'all') {
            $data->where('isblacklist', $isblacklist);
        }

        $piutangList = $data->where('status',0)->orderBy('companyidgroup')->get()->groupBy('companyidgroup');

        return Excel::download(new PiutangExport($piutangList), 'PiutangList - '.Carbon::now()->format('d m Y'));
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
        abort_if(Gate::denies('update_arlist'), Response::HTTP_FORBIDDEN, '403 Forbidden');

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

    public function sendEmails(Request $request)
    {
        abort_if(Gate::denies('menu_arlist'), Response::HTTP_FORBIDDEN, '403 Forbidden');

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
        $vendorsByCompany = EmailVendor::with('ccEmail:email_vendor_id,email')
        ->whereIn('companyid', $companyIds)
        ->get()->groupBy('companyid');
        if ($vendorsByCompany->count() > 0) {
            foreach ($vendorsByCompany as $companyId => $vendors) {
                GenerateARJob::dispatch($ids, $companyId, $vendors);
            }
        }

        return response()->json(['message' => ['Email dalam pengiriman']], 200);
    }
}
