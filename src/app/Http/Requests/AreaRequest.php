<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AreaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'=>['required','string','max:10','unique:areas']
        ];
    }

    public function messages(){
        
        return[

            'name.required'=>'都道府県名を入力してください',    
            'name.string'=>'都道府県名を文字列で入力してください',
            'name.max'=>'都道府県名を10文字以下で入力してください',
            'name.unique'=>'都道府県名が既に存在しています',
        ];
    }
}
