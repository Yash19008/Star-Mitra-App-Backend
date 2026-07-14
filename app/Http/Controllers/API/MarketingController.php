<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Validator;
use App\Models\MarketingCategory;
use App\Models\MarketingPoster;
use App\Models\AuditLog;
use App\Services\SearchSortService;
use Illuminate\Support\Facades\Auth;

class MarketingController extends Controller
{
    public function __construct(){
        $this->main_module = 'Marketing Category';
    }
    public function query()
    {
        $query = MarketingCategory::query();
        return $query;
    }
    public function activeMarketingCategory() {
        $query = $this->query();
        $query = $query->where('is_active', 'yes')->get()->append('is_new_status');
        $arr = [];
        foreach ($query as $key => $value) {
            array_push($arr,array(
                'id'=>$value->id,
                'category_name'=>$value->category_name,
                'thumbnail_image'=>$value->thumbnail_image ? asset('storage/uploads/marketing/'.$value->thumbnail_image) : '',
                'icon_url'=>$value->icon ? asset('storage/uploads/marketing/'.$value->icon) : '',
                'is_active'=>$value->is_active,
                'is_new'=>$value->is_new_status,
                'created_by'=>$value->created_by,
                'created_at'=>$value->created_at
            ));
        }
        return $this->sendSuccessResponse($arr);
      //  return $this->success('Marketing Category active List', $query, 200);
    }
    public function all() {
        $query = $this->query();
        $query = $query->get();
        $arr = [];
        foreach ($query as $key => $value) {
            array_push($arr,array(
                'id'=>$value->id,
                'category_name'=>$value->category_name,
                'thumbnail_image'=>$value->thumbnail_image ? asset('storage/uploads/marketing/'.$value->thumbnail_image) : '',
                'icon_url'=>$value->icon ? asset('storage/uploads/marketing/'.$value->icon) : '',
                'is_active'=>$value->is_active,
                'is_new'=> $value->is_new,
                'is_new_expiry'=>$value->is_new_expiry,
                'created_by'=>$value->created_by,
                'created_at'=>$value->created_at
            ));
        }
        return $this->sendSuccessResponse($arr);
      //  return $this->success('Marketing Category List', $query, 200);
    }
    public function categoryWiseMarketing($id) {
        //PASS ID OF MARKETING CATEGORY ID FOR WHICH WE NEED MARKETING DATA
        $data = MarketingPoster::where('marketing_category_id','=',$id)->get();
        $arr = [];
        foreach ($data as $key => $value) {
            array_push($arr,array(
                'id'=>$value->id,
                'marketing_category_id'=>$value->marketing_category_id,
                'category_name'=>$value->marketing_category->category_name,
                'poster'=>$value->poster ? asset('storage/uploads/marketing/'.$value->poster) : '',
                'vimeo_link'=>$value->vimeo_link,
                'remarks'=>$value->remarks ? $value->remarks : NULL,
                'is_active'=>$value->is_active,
                'is_new'=>Carbon::parse($value->is_new_expiry)->gt(Carbon::now()) ? true : false,
                'created_by'=>$value->created_by,
                'created_at'=>$value->created_at
            ));
        }
        return $this->sendSuccessResponse($arr);
        //return $this->success('Marketing List', $data, 200);
    }
    public function getTableColumn()
    {
        return array("id"=>"id","category_name" => "category_name",'thumbnail_image'=>'thumbnail_image','is_active'=>'is_active','created_by'=>'created_by','created_at'=>'created_at');
    }
}
