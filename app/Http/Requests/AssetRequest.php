<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        if ($this->isMethod('post')) {
            return (bool) $this->user()?->canAccessPemeliharaanAlat();
        }

        return (bool) $this->user()?->isPemeliharaanManager();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $isCreate = $this->isMethod('post');

        return [
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
            'code' => [$isCreate ? 'nullable' : 'required', 'string', 'max:30', Rule::unique('assets', 'code')->ignore($this->route('asset'))],
            'name' => ['required', 'string', 'max:150'],
            'subtitle' => ['nullable', 'string', 'max:200'],
            'location' => ['required', 'string', 'max:150'],
            'brand' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
