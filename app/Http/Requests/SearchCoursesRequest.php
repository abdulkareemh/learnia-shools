<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchCoursesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'query' => 'required|string|min:2|max:255',
            'study_year_id' => 'nullable|exists:study_years,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'sort' => 'nullable|in:popular,recent,rating,title',
            'per_page' => 'nullable|integer|min:1|max:100',
            'page' => 'nullable|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'query.required' => 'Search query is required',
            'query.min' => 'Search query must be at least 2 characters',
            'study_year_id.exists' => 'Selected study year is invalid',
            'teacher_id.exists' => 'Selected teacher is invalid',
            'sort.in' => 'Sort parameter must be one of: popular, recent, rating, title',
            'per_page.max' => 'Maximum items per page is 100',
        ];
    }

    /**
     * Get validated data with defaults
     */
    public function getFilters(): array
    {
        $filters = $this->validated();

        // Set default sort
        if (!isset($filters['sort'])) {
            $filters['sort'] = 'popular';
        }

        // Set default per_page
        if (!isset($filters['per_page'])) {
            $filters['per_page'] = 15;
        }

        return $filters;
    }
}