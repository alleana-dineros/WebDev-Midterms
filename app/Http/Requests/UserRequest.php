<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = $this->route('user')?->id ?? $this->route('user_id'); 

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'email',
                Rule::unique('blog_users', 'email')->ignore($userId, 'user_id'),
            ],
            'status_id' => ['nullable', 'exists:statuses,id'],
        ];
    }

    public function messages(){
        return[
            'name.required' => 'Name is required', 
            'name.max' => 'The name is too long', 
            'email.required' => "Email is required",
            'email.email' => 'Please enter a valid email address', 
            'email.unique' => 'That email is already used', 
        ];
    }
}
