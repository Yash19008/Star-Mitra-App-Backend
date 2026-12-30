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
        $inputTbl = $request->input('tbl') ?: $request->input('table');
        $rawTbl = Common_function::decrypt($inputTbl);
        $allowedTables = ['marketing_posters', 'marketing_videos', 'other_calculators'];
        if (!$rawTbl || !in_array($rawTbl, $allowedTables)) {
            if (in_array($inputTbl, $allowedTables)) {
                $rawTbl = $inputTbl;
            }
        }

        $id = (int)$request->input('id');

        if (!$rawTbl || !$id) {
            return response()->json(['code' => '0', 'message' => 'Invalid parameters'], 400);
        }

        $row = DB::table($rawTbl)->where('id', $id)->first();
        if (!$row) {
            return response()->json(['code' => '0', 'message' => 'Record not found'], 404);
        }

        $newStatus = ($row->is_paid === 'paid') ? 'free' : 'paid';

        DB::table($rawTbl)->where('id', $id)->update([
            'is_paid' => $newStatus,
            'updated_at' => Carbon::now()
        ]);

        return response()->json([
            'code' => '1',
            'is_paid' => $newStatus,
            'message' => 'Status changed to ' . ucfirst($newStatus) . ' successfully.'
        ]);
    }
}
