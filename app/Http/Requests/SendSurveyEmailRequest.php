<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SendSurveyEmailRequest extends FormRequest
{
    /**
     * Languages the result email can be written in.
     *
     * @var list<string>
     */
    public const SUPPORTED_LANGUAGES = ['ko', 'en', 'ja', 'zh'];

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
        $rules = [
            'email' => ['required', 'email', 'max:255'],
            'lang' => ['nullable', 'string'],
        ];

        foreach (['rank1Data', 'rank2Data', 'rank3Data'] as $rankKey) {
            $rules[$rankKey] = ['required', 'array'];
            $rules["{$rankKey}.title"] = ['required', 'array'];
            $rules["{$rankKey}.title.*"] = ['nullable', 'string', 'max:200'];
            $rules["{$rankKey}.text"] = ['required', 'array'];
            $rules["{$rankKey}.text.*"] = ['nullable', 'string', 'max:5000'];
        }

        return $rules;
    }

    /**
     * The requested language, falling back to English when unsupported.
     */
    public function language(): string
    {
        $language = $this->input('lang');

        return in_array($language, self::SUPPORTED_LANGUAGES, true) ? $language : 'en';
    }

    /**
     * The top three ranked results in order.
     *
     * @return array{0: array<string, mixed>, 1: array<string, mixed>, 2: array<string, mixed>}
     */
    public function rankedResults(): array
    {
        return [
            $this->validated('rank1Data'),
            $this->validated('rank2Data'),
            $this->validated('rank3Data'),
        ];
    }
}
