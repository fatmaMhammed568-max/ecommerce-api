<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user');

        $commonRules = [
            'name' => 'required|string|max:100',
            'email' => ['required','email','max:150', Rule::unique('users')->ignore($userId)],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'role' => 'nullable|integer|between:0,1',
        ];

        if ($this->isMethod('POST')) {
            return array_merge($commonRules, ['password' => ['required','confirmed', Password::defaults()]]);
        }

        return array_merge($commonRules, ['password' => ['nullable','confirmed', Password::defaults()]]);
    }

    public function messages(): array
    {
        return [
            'name.required' => 'حقل الاسم مطلوب.',
            'name.max' => 'يجب ألا يتجاوز الاسم 100 حرف.',
            'email.required' => 'حقل البريد الإلكتروني مطلوب.',
            'email.email' => 'يجب أن يكون البريد الإلكتروني صالحاً.',
            'email.unique' => 'البريد الإلكتروني مستخدم بالفعل.',
            'phone.max' => 'يجب ألا يتجاوز رقم الهاتف 20 رقماً.',
            'password.required' => 'حقل كلمة المرور مطلوب.',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق.',
            'role.between' => 'يجب أن تكون الصلاحية بين 0: مستخدم و1: أدمن.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status'=> false,
            'message'=> 'Validation errors',
            'errors'=> $validator->errors()
        ], 422));
    }
}
