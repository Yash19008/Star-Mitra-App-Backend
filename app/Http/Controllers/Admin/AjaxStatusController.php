<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Common_function;
use App\Models\Admin\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AjaxStatusController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $db_pre = DB::getTablePrefix();

        $tbl = $db_pre . '' . Common_function::decrypt($request->input('tbl'));
        $id = (int)$request->input('id');

        DB::statement("UPDATE " . $tbl . " SET is_active = (CASE WHEN is_active = 'yes' THEN 'no' ELSE 'yes' END), updated_at = '" . Carbon::now() . "' WHERE id = " . $id);
        return response()->json(['code' => '1']);
    }

    public function togglePaidStatus(Request $request)
    {
        $db_pre = DB::getTablePrefix();

        $tbl = $db_pre . '' . Common_function::decrypt($request->input('tbl'));
        $id = (int)$request->input('id');

        DB::statement("UPDATE " . $tbl . " SET is_paid = (CASE WHEN is_paid = 'paid' THEN 'free' ELSE 'paid' END), updated_at = '" . Carbon::now() . "' WHERE id = " . $id);

        $row = DB::table($tbl)->select('is_paid')->where('id', $id)->first();
        $isPaid = $row ? $row->is_paid : 'free';

        return response()->json([
            'code' => '1',
            'is_paid' => $isPaid,
            'message' => 'Status changed to ' . ucfirst($isPaid) . ' successfully.'
        ]);
    }
}
