<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Validator;
use App\Models\DownloadCategory;
use App\Models\Download;
use App\Models\AuditLog;
use App\Services\SearchSortService;
use Illuminate\Support\Facades\Auth;

class DownloadController extends Controller
{
    public function __construct(){
        $this->main_module = 'Download Category';
    }
    public function query()
    {
        $query = DownloadCategory::query();
        return $query;
    }
    public function activeDownloadCategory() {
        $query = $this->query();
        $query = $query->where('is_active', 'yes')->get()->append('is_new_status');
        $arr = [];
        foreach ($query as $key => $value) {
            array_push($arr,array(
                'id'=>$value->id,
                'category_name'=>$value->category_name,
                'thumbnail_image'=>$value->thumbnail_image ? asset('storage/uploads/downloads/'.$value->thumbnail_image) : '',
                'icon_url'=>$value->icon ? asset('storage/uploads/downloads/'.$value->icon) : '',
                'is_active'=>$value->is_active,
                'is_new'=>$value->is_new_status,
                'created_by'=>$value->created_by,
                'created_at'=>$value->created_at
            ));
        }
        return $this->sendSuccessResponse($arr);
       // return $this->success('Download Category active List', $query, 200);
    }
    public function all() {
        $query = $this->query();
        $query = $query->get();
        $arr = [];
        foreach ($query as $key => $value) {
            array_push($arr,array(
                'id'=>$value->id,
                'category_name'=>$value->category_name,
                'thumbnail_image'=>$value->thumbnail_image ? asset('storage/uploads/downloads/'.$value->thumbnail_image) : '',
                'icon_url'=>$value->icon ? asset('storage/uploads/downloads/'.$value->icon) : '',
                'is_active'=>$value->is_active,
                'is_new'=> $value->is_new,
                'is_new_expiry'=>$value->is_new_expiry,
                'created_by'=>$value->created_by,
                'created_at'=>$value->created_at
            ));
        }
        return $this->sendSuccessResponse($arr);
        //return $this->success('Download Category List', $query, 200);
    }
    public function categoryWiseDownload($id) {
        //PASS ID OF DOWNLOAD CATEGORY ID FOR WHICH WE NEED DOWNLOADS DATA
        $data = Download::where('download_category_id','=',$id)->get();
        $arr = [];
        foreach ($data as $key => $value) {
            array_push($arr,array(
                'id'=>$value->id,
                'download_category_id'=>$value->download_category_id,
                'category_name'=>$value->download_category->category_name,
                'file_name'=>$value->file_name ? asset('storage/uploads/downloads/'.$value->file_name) : '',
                'remark'=>$value->remark ? $value->remark : NULL,
                'is_active'=>$value->is_active,
                'is_new'=>Carbon::parse($value->is_new_expiry)->gt(Carbon::now()) ? true : false,
                'created_by'=>$value->created_by,
                'created_at'=>$value->created_at
            ));
        }
        return $this->sendSuccessResponse($arr);
       // return $this->success('Downloads List', $data, 200);
    }
    public function getTableColumn()
    {
        return array("id"=>"id","category_name" => "category_name",'thumbnail_image'=>'thumbnail_image','is_active'=>'is_active','created_by'=>'created_by','created_at'=>'created_at');
    }
}
