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
        $query = MarketingCategory::select($this->getTableColumn());
        return $query;
    }
    public function activeMarketingCategory() {
        $query = $this->query();
        $query = $query->where('is_active', 'yes')->get();
        return $this->success('Marketing Category active List', $query, 200);
    }
    public function all() {
        $query = $this->query();
        $query = $query->get();
        return $this->success('Marketing Category List', $query, 200);
    }
    public function categoryWiseMarketing($id) {
        //PASS ID OF MARKETING CATEGORY ID FOR WHICH WE NEED MARKETING DATA 
        $data = MarketingPoster::where('marketing_category_id','=',$id)->get();
        
        return $this->success('Marketing List', $data, 200);
    }
    public function getTableColumn()
    {
        return array("id"=>"id","category_name" => "category_name",'thumbnail_image'=>'thumbnail_image','is_active'=>'is_active','created_by'=>'created_by','created_at'=>'created_at');
    }
}
