<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Validator;
use App\Models\SalesToolCategory;
use App\Models\SalesTools;
use App\Models\AuditLog;
use App\Services\SearchSortService;
use Illuminate\Support\Facades\Auth;

class SalesToolsController extends Controller
{
    public function __construct(){
        $this->main_module = 'Sales Tools Category';
    }
    public function query()
    {
        $query = SalesToolCategory::query()->orderBy('id', 'DESC');
        return $query;
    }
    public function activeSalesToolCategory() {
        $query = $this->query();
        $query = $query->where('is_active', 'yes')->get()->append('is_new_status');
        $arr = [];
        foreach ($query as $key => $value) {
            array_push($arr,array(
                'id'=>$value->id,
                'category_name'=>$value->category_name,
                'thumbnail_image'=>$value->thumbnail_image ? asset('storage/uploads/sales_tools/'.$value->thumbnail_image) : '',
                'icon_url'=>$value->icon ? asset('storage/uploads/sales_tools/'.$value->icon) : '',
                'is_active'=>$value->is_active,
                'is_new'=>$value->is_new_status,
                'created_by'=>$value->created_by,
                'created_at'=>$value->created_at
            ));
        }
        return $this->sendSuccessResponse($arr);
        return $this->success('Sales Tool Category active List', $query, 200);
    }
    public function all() {
        $query = $this->query();
        $query = $query->get();
        $arr = [];
        foreach ($query as $key => $value) {
            array_push($arr,array(
                'id'=>$value->id,
                'category_name'=>$value->category_name,
                'thumbnail_image'=>$value->thumbnail_image ? asset('storage/uploads/sales_tools/'.$value->thumbnail_image) : '',
                'icon_url'=>$value->icon ? asset('storage/uploads/sales_tools/'.$value->icon) : '',
                'is_active'=>$value->is_active,
                'is_new'=>$value->is_new,
                'is_new_expiry'=>$value->is_new_expiry,
                'created_by'=>$value->created_by,
                'created_at'=>$value->created_at
            ));
        }
        return $this->sendSuccessResponse($arr);
       // return $this->success('Sales Tool Category List', $query, 200);
    }
    public function categoryWiseSalesTool($id) {
        //PASS ID OF SALES CATEGORY ID FOR WHICH WE NEED DOWNLOADS DATA
        $data = SalesTools::where('sales_tools_category_id','=',$id)->get();
        $arr = [];
        foreach ($data as $key => $value) {
            array_push($arr,array(
                'id'=>$value->id,
                'sales_tools_category_id'=>$value->sales_tools_category_id,
                'category_name'=>$value->sales_category->category_name,
                'file_name'=>$value->file_name ? asset('storage/uploads/sales_tools/'.$value->file_name) : '',
                'remarks'=>$value->remarks ? $value->remarks : NULL,
                'link'=>$value->link ? $value->link : NULL,
                'is_active'=>$value->is_active,
                'is_new'=> Carbon::parse($value->is_new_expiry)->gt(Carbon::now()) ? true : false,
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
