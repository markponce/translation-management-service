<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTranslationRequest extends FormRequest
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
                    'key' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9_.-]+$/'],
                    'tags' => ['array'],
                    'tags.*' => ['string', 'max:50'],
                    'content' => ['required', 'array'],
                    'content.*.locale' => ['required', 'string', 'exists:locales,code'],
                    'content.*.value' => ['required', 'string'],
                ];
    }
}
