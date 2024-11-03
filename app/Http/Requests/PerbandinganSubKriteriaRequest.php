<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PerbandinganSubKriteriaRequest extends FormRequest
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
            'kriteria_id'   => 'required|exists:kriteria,id',
            'id1.*'         => 'required|exists:sub_kriteria,id',
            'id2.*'         => 'required|exists:sub_kriteria,id',
            'nilai.*'       => 'required|numeric|not_in:0'
        ];
    }
}
