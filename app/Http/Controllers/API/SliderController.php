<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Validator;
use App\Models\Slider;
use App\Models\SliderBottom;
use App\Services\SearchSortService;
use Illuminate\Support\Facades\Auth;

class SliderController extends Controller
{
    public function __construct(){
        $this->main_module = 'Proposals';
        $current = Carbon::now();
        $this->currentDateTime = $current->toDateTimeString();
    }
  
    public function sliders() {
        //PASS ID OF MARKETING CATEGORY ID FOR WHICH WE NEED MARKETING DATA 
        $data = Slider::where('is_active','=','yes')->get();
        $arr = [];
        foreach ($data as $key => $value) {
            array_push($arr,array(
                'id'=>$value->id,
                'slider'=>$value->slider ? asset('storage/uploads/sliders/'.$value->slider) : '',
                'link'=>$value->link ? $value->link : NULL,
                'remarks'=>$value->remarks ? $value->remarks : NULL,
                'is_active'=>$value->is_active,
                'created_by'=>$value->created_by,
                'created_at'=>$value->created_at
            ));
        }
        return $this->sendSuccessResponse($arr);
    }
    public function bottom_sliders(){
        $data = SliderBottom::where('is_active','=','yes')->get();
        $arr = [];
        foreach ($data as $key => $value) {
            array_push($arr,array(
                'id'=>$value->id,
                'slider'=>$value->slider ? asset('storage/uploads/sliders/'.$value->slider) : '',
                'remarks'=>$value->remarks ? $value->remarks : NULL,
                'link'=>$value->link ? $value->link : NULL,
                'is_active'=>$value->is_active,
                'created_by'=>$value->created_by,
                'created_at'=>$value->created_at
            ));
        }
        return $this->sendSuccessResponse($arr);
    }
}
