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
        $query = DownloadCategory::select($this->getTableColumn());
        return $query;
    }
    public function activeDownloadCategory() {
        $query = $this->query();
        $query = $query->where('is_active', 'yes')->get();
        return $this->success('Download Category active List', $query, 200);
    }
    public function all() {
        $query = $this->query();
        $query = $query->get();
        return $this->success('Download Category List', $query, 200);
    }
    public function categoryWiseDownload($id) {
        //PASS ID OF DOWNLOAD CATEGORY ID FOR WHICH WE NEED DOWNLOADS DATA 
        $data = Download::where('download_category_id','=',$id)->get();
        
        return $this->success('Downloads List', $data, 200);
    }
    public function getTableColumn()
    {
        return array("id"=>"id","category_name" => "category_name",'thumbnail_image'=>'thumbnail_image','is_active'=>'is_active','created_by'=>'created_by','created_at'=>'created_at');
    }
}
