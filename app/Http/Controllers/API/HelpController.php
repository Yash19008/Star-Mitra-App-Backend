<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Validator;
use App\Models\HelpCategory;
use App\Models\Help;
use App\Models\AuditLog;
use App\Services\SearchSortService;
use Illuminate\Support\Facades\Auth;

class HelpController extends Controller
{
    
    public function __construct(){
        $this->main_module = 'Help Category';
    }
    public function query()
    {
        $query = HelpCategory::select($this->getTableColumn());
        return $query;
    }
    public function activeHelpCategory() {
        $query = $this->query();
        $query = $query->where('is_active', 'yes')->get();
        $arr = [];
        foreach ($query as $key => $value) {
            array_push($arr,array(
                'id'=>$value->id,
                'category_name'=>$value->category_name,
                'thumbnail_image'=>$value->thumbnail_image ? asset('storage/uploads/helps/'.$value->thumbnail_image) : '',
                'is_active'=>$value->is_active,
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
                'thumbnail_image'=>$value->thumbnail_image ? asset('storage/uploads/helps/'.$value->thumbnail_image) : '',
                'is_active'=>$value->is_active,
                'created_by'=>$value->created_by,
                'created_at'=>$value->created_at
            ));
        }
        return $this->sendSuccessResponse($arr);
        //return $this->success('Download Category List', $query, 200);
    }
    public function categoryWiseHelp($id) {
        //PASS ID OF HELP CATEGORY ID FOR WHICH WE NEED DOWNLOADS DATA 
        $data = Help::where('help_category_id','=',$id)->get();
        $arr = [];
        foreach ($data as $key => $value) {
            array_push($arr,array(
                'id'=>$value->id,
                'help_category_id'=>$value->help_category_id,
                'category_name'=>$value->help_category->category_name,
                'video_link'=>$value->video_link ? $value->video_link : NULL,
                'title'=>$value->title ? $value->title : NULL,
                'description'=>$value->description ? $value->description : NULL,
                'is_active'=>$value->is_active,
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
