<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSurveyRequest extends FormRequest
{
    /**
     * Number of answers that make up one desire factor.
     */
    public const ANSWERS_PER_FACTOR = 6;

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
        return [
            'answers' => [
                'bail',
                'required',
                'array',
                'min:'.self::ANSWERS_PER_FACTOR,
                'max:1000',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (is_array($value) && count($value) % self::ANSWERS_PER_FACTOR !== 0) {
                        $fail('The :attribute count must be a multiple of '.self::ANSWERS_PER_FACTOR.'.');
                    }
                },
            ],
            'answers.*' => ['required', 'integer'],
        ];
    }
}
