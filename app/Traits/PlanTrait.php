<?php

namespace App\Traits;
use App\Models\PlanMaster;

trait PlanTrait {

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function planName($id) {  
        // Fetch Category name from category table.
        
        $plan = PlanMaster::where('id',$id)->first(); 
        if(!$plan){
            return $this->sendErrorResponse(array('message'=>trans('custom.error_plan_not_exists')));
        }else{
            return $plan->plan_name;
        }
        //return view('users')->with(compact('users'));
    }
}