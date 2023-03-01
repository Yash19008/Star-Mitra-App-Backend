<?php

namespace App\Http\Requests\Masters;

use Illuminate\Foundation\Http\FormRequest;

class EntryAgeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        //If you're using some another access control, you can return  true here. 
        //Returning false would block this request. sending 403 back as response
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $arr = explode('@', $this->route()->getActionName());
        $method = $arr[1];
        switch ($method) {
            case 'store':
            case 'update':
                return [
                    'plan_id' => 'required',
                    'from_age'=>'required',
                    'from_unit'=>'required',
                    'to_age'=>'required',
                    'to_unit'=>'required',
                    'is_active'=>'required|in:0,1',
                ];
        }
        return [];
    }
}
