<?php

namespace App\Http\Controllers\API\Masters;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\PlanMaster;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Exception;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Imports\PremiumImportCls;

class ImportExcelController extends Controller
{
    public function import(Request $request)
    {
        $this->validate($request, [
         'plan_id'=>'required',
         'select_file'  => 'required|mimes:xls,xlsx'
        ]);

        
         $path = $request->file('select_file')->getRealPath();
       
        Excel::import(new PremiumImportCls($request->plan_id),$path);
        return $this->sendPostSuccessResponse(array(
            'message' => trans('custom.succ_imported_created'),
        ));
    }    
}
