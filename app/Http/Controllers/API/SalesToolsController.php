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
        $query = SalesToolCategory::select($this->getTableColumn());
        return $query;
    }
    public function activeSalesToolCategory() {
        $query = $this->query();
        $query = $query->where('is_active', 'yes')->get(); 
        return $this->success('Sales Tool Category active List', $query, 200);
    }
    public function all() {
        $query = $this->query();
        $query = $query->get();
        return $this->success('Sales Tool Category List', $query, 200);
    }
    public function categoryWiseSalesTool($id) {
        //PASS ID OF SALES CATEGORY ID FOR WHICH WE NEED DOWNLOADS DATA 
        $data = SalesTools::where('sales_tools_category_id','=',$id)->get();
        
        return $this->success('Sales Tools List', $data, 200);
    }
    public function getTableColumn()
    {
        return array("id"=>"id","category_name" => "category_name",'thumbnail_image'=>'thumbnail_image','is_active'=>'is_active','created_by'=>'created_by','created_at'=>'created_at');
    }
}
