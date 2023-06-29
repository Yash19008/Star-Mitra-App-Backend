<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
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
            case 'update':
                return [
                    'full_name' => 'required|max:255',
                    'email_id' => 'required|email',
                    'mobile'=>'required|numeric',
                    'date_of_birth'=>'required|date_format:Y-m-d',
                    'gender'=>'in:male,female,other',
                    'address'=>'required',
                    'city'=>'required',
                    'state'=>'required',
                    'pincode'=>'required',
                    'photo'=>'nullable'
                ];
        }
        return [];
    }
}
