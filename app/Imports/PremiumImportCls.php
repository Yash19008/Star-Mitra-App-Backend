<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use App\Models\PremiumImport;
use App\Models\SumAssuredMaster;
use App\Models\ParameterMaster;
use DB;
use App\Models\PlanMaster;
use Excel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\ToCollection;

class PremiumImportCls implements  ToCollection
{
    /**
    * @param Collection $collection
    */
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
  
    public function  __construct($plan_id)
    {
        //GET PLAN ID PASSED FROM CONTROLLER
        $this->plan_id = $plan_id;
    }
    public function collection(Collection $rows)
    { 
        $planId = $this->plan_id;
        $planData = PlanMaster::where('id','=',$planId)->first();
        $rowWise = $rows; 
        $columnWise = array_map(function (...$rows) {
            return $rows;
        }, ...$rows->values()->toArray());

       //SUM ASSURED
       $sumassured = [];
       $sumassuredId = [];
        foreach ($rowWise[0] as $key => $value) {
            if($value != ''){
                // $sumassured[] = array(
                //     'sum_assured'=>$value
                // );
                //sumassure id get
                $sumassured_data = SumAssuredMaster::where('sum_assured','=',$value)->first(); 
                array_push($sumassured,array('sum_assured_id'=>$sumassured_data->id,'sum_assured'=>$value));
            } 
        }
      
        //PARAMETER NAMES
        $parameterName = [];
        $parameterId = [];
        $finalData = [];
        foreach ($columnWise[0] as $key => $value) {
            if($value != ''){
                // $parameterName[] = array(
                //     'parameter_name'=>$value
                // );
                array_push($parameterName,$value);
                //parameter id get
                $parameter_data = ParameterMaster::where('parameter_name','=',$value)->first(); 
                //array_push($parameterId,$parameter_data->id);
                array_push($parameterId,array('parameter_id'=>$parameter_data->id,'parameter_name'=>$value));
            } 
        }
      
       $count = 0;
       // echo '<pre>';print_r($parameterId);echo '</pre>';exit;
        
       for ($i=1; $i <= (count($columnWise)) ; $i++) { 
     
            for ($j=1; $j < (count($rowWise)-1) ; $j++) { 
               
              $parameter_value = $rowWise[$i][$j];
                $finalData[$count]['plan_id'] = $planId;
                $finalData[$count]['plan_name'] = $planData->plan_name;
                $finalData[$count]['parameter_id'] = $parameterId[$i-1]['parameter_id'];
                $finalData[$count]['parameter_name'] = $parameterId[$i-1]['parameter_name'];
                $finalData[$count]['sum_assured_id'] = $sumassured[$j-1]['sum_assured_id'];
                $finalData[$count]['sum_assured_amount'] = $sumassured[$j-1]['sum_assured'];
                $finalData[$count]['paramter_value'] = $parameter_value;
                $count++;
            }
       }
       PremiumImport::insert($finalData);   
    }
}
