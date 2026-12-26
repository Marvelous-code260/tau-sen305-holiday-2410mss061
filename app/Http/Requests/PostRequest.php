<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $required = $this->isMethod('patch') ? 'sometimes|required' : 'required';

        return [
            'category_id' => "$required|exists:categories,id",
            'title' => "$required|string|max:200",
            'body' => "$required|string|max:10000",
            'status' => "$required|in:draft,published",
        ];
    }
}
