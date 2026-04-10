<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PortfolioRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'             => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'detail'            => 'nullable|string',
            'project_date'      => 'nullable|date',
            'images'            => 'nullable|array',
            'images.*'          => 'image|max:2048',
        ];
    }
}