<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProposalRequest extends FormRequest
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
                    'user_id' => 'required|numeric',
                    'client_name' => 'required|max:255',
                    'date'=>'required|date_format:Y-m-d',
                    'plan_variant' => 'nullable|string',
                    'plan_id' => 'nullable|integer',
                    'zone' => 'nullable|string',
                    'family_size' => 'nullable|string',
                    'highest_age' => 'nullable|integer',
                    'member_ages' => 'nullable|array',
                    'sum_insured' => 'nullable|numeric',
                    'premium_amount' => 'nullable|numeric',
                    'payment_option' => 'nullable|in:Lumpsum,BNPL',
                    'bnpl_vendor' => 'nullable|in:Finsall,BimaPay',
                    'proposal_status_id' => 'nullable|integer'
                ];
        }
        return [];
    }
}
