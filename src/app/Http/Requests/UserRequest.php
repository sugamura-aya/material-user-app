<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
            'name'=>['required','string','max:30']
        ];
    }

    public function messages(){
        return[
            'name.required'=>'お名前を入力してください',
            'name.string'=>'お名前を文字列で入力してください',
            'name.max'=>'お名前を30文字以内で入力してください',
        ];
    }
}
