<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Http\Requests\BugRequest;
use Validator;
use App\Models\Bugs;
use App\Models\AuditLog;
use App\Services\SearchSortService;
use Illuminate\Support\Facades\Auth;

class BugsReportController extends Controller
{
    public function __construct(){
        $this->main_module = 'BugsReport';
        $current = Carbon::now();
        $this->currentDateTime = $current->toDateTimeString();
    }
    public function query()
    {
        $query = Bugs::select($this->getTableColumn());
        return $query;
    }
    public function store(BugRequest $request)
    {  
        $bugValues = [
            'user_id' => ($request->user_id != '') ? $request->user_id : NULL,
            'timestamp' =>  $this->currentDateTime,
            'remarks' => ($request->remarks !='' ? $request->remarks : NULL),
            'is_active' => ($request->is_active !='' ? $request->is_active : 'yes'),
            'created_by'=>Auth::user()->id,
        ];
        $file = $request->file;     
        
        if($file) {
            $fileNamePhoto = time().'_'.trim($file->getClientOriginalName());
            
            $filePath = $file->storeAs('uploads/bugs', $fileNamePhoto, 'public');
            // $fileModel->save();

            $bugValues['attachment'] = $fileNamePhoto;
        }

        $bug = Bugs::create($bugValues);
     
        $newData = [
            'user_id' => ($request->user_id != '') ? $request->user_id : NULL,
            'timestamp' =>  $this->currentDateTime,
            'remarks' => ($request->remarks !='' ? $request->remarks : NULL),
            'attachment' => ($request->attachment !='' ? $fileNamePhoto : NULL),
            'is_active' => ($request->is_active !='' ? $request->is_active : 'yes'),
            'created_by'=>Auth::user()->id,
        ];
        $newDataArr = json_encode($newData);

        //AUDIT LOG  ENTRY FOR ACTIONS
        $auditInfo = [
            'user_id' => Auth::user()->id,
            'timestamp' => Carbon::now(),
            'ip_address' => ip2long(\Request::ip()),
            'action' => 'Add',
            'module' => $this->main_module,
            'message' => 'Bug newly added.',
            'old_data' => '',
            'new_data' => $newDataArr,
            'other_info' => '',
        ];

        AuditLog::create($auditInfo);

        // SUCCESS RESPONSE
        return $this->sendPostSuccessResponse(array(
            'message' => trans('custom.succ_bug_created'),
            'bugId' => $bug->id,
        ));
    }
    public function getTableColumn()
    {
        return array("id"=>"id","user_id" => "user_id",'timestamp'=>'timestamp','attachment'=>'attachment','remarks'=>'remarks','is_active'=>'is_active','created_by'=>'created_by','created_at'=>'created_at');
    }
}
