<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;


class storeUserRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'data.attributes.name' => ['required', 'string', 'unique:users,name'],
            'data.attributes.email' =>  ['required', 'email', 'unique:users,email'],
            'data.attributes.password' => ['required', 'confirmed' , Password::min(3)]
        ];
    }

    public function messages()
    {
        return [
            'data.attributes.name.unique' => 'That username has already been taken. Try another.',
            'data.attributes.name.required' => 'Username is required',
            'data.attributes.email.unique' => 'That email has already been taken. Try another.' ,
            'data.attributes.email.required' => 'Email is required.',
            'data.attributes.password.required' => 'a Password is required.',
            'data.attributes.password.confirmed' => 'Passwords do not match.',
            'data.attributes.password.min' => 'password too short.',

        ];

    }
}
