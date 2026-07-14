<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Validator;
use App\Models\ServicingToolCategory;
use App\Models\ServicingTool;
use App\Models\AuditLog;
use App\Services\SearchSortService;
use Illuminate\Support\Facades\Auth;

class ServicingToolController extends Controller
{
    public function __construct(){
        $this->main_module = 'Servicing Tool Category';
    }
    public function query()
    {
        $query = ServicingToolCategory::query()->orderBy('id', 'DESC');
        return $query;
    }
    public function activeServicingToolCategory() {
        $query = $this->query();
        $query = $query->where('is_active', 'yes')->get()->append('is_new_status');
        $arr = [];
        foreach ($query as $key => $value) {
            array_push($arr,array(
                'id'=>$value->id,
                'category_name'=>$value->category_name,
                'thumbnail_image'=>$value->thumbnail_image ? asset('storage/uploads/servicing_tools/'.$value->thumbnail_image) : '',
                'icon_url'=>$value->icon ? asset('storage/uploads/servicing_tools/'.$value->icon) : '',
                'is_active'=>$value->is_active,
                'is_new'=>$value->is_new_status,
                'created_by'=>$value->created_by,
                'created_at'=>$value->created_at
            ));
        }
        return $this->sendSuccessResponse($arr);
        return $this->success('Servicing tool Category active List', $query, 200);
    }
    public function all() {
        $query = $this->query();
        $query = $query->get();
        $arr = [];
        foreach ($query as $key => $value) {
            array_push($arr,array(
                'id'=>$value->id,
                'category_name'=>$value->category_name,
                'thumbnail_image'=>$value->thumbnail_image ? asset('storage/uploads/servicing_tools/'.$value->thumbnail_image) : '',
                'icon_url'=>$value->icon ? asset('storage/uploads/servicing_tools/'.$value->icon) : '',
                'is_active'=>$value->is_active,
                'created_by'=>$value->created_by,
                'created_at'=>$value->created_at
            ));
        }
        return $this->sendSuccessResponse($arr);
       // return $this->success('Sales Tool Category List', $query, 200);
    }
    public function categoryWiseServicingTool($id) {
        //PASS ID OF SALES CATEGORY ID FOR WHICH WE NEED DOWNLOADS DATA
        $data = ServicingTool::where('servicing_tools_category_id','=',$id)->orderBy('id', 'DESC')->get();
        $arr = [];
        foreach ($data as $key => $value) {
            array_push($arr,array(
                'id'=>$value->id,
                'servicing_tools_category_id'=>$value->servicing_tools_category_id,
                'category_name'=>$value->servicing_category->category_name,
                'file_name'=>$value->file_name ? asset('storage/uploads/servicing_tools/'.$value->file_name) : NULL,
                'link'=>$value->link ? $value->link : NULL,
                'remarks'=>$value->remarks ? $value->remarks : NULL,
                'message'=> ($value->message ? $value->message : NULL) . '\n\n' . ($value->link ? $value->link : NULL),
                'is_active'=>$value->is_active,
                'is_new'=>Carbon::parse($value->is_new_expiry)->gt(Carbon::now()) ? true : false,
                'created_by'=>$value->created_by,
                'created_at'=>$value->created_at
            ));
        }
        return $this->sendSuccessResponse($arr);
        return $this->success('Sales Tools List', $data, 200);
    }
    public function getTableColumn()
    {
        return array("id"=>"id","category_name" => "category_name",'thumbnail_image'=>'thumbnail_image','is_active'=>'is_active','created_by'=>'created_by','created_at'=>'created_at');
    }
}
