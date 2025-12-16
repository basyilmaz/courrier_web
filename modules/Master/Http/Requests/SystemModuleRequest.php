<?php

declare(strict_types=1);

namespace Modules\Master\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SystemModuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->is_super_admin === true;
    }

    public function rules(): array
    {
        $moduleId = $this->route('module')?->id;

        return [
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('system_modules', 'slug')->ignore($moduleId),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_enabled' => ['sometimes', 'boolean'],
            'version' => ['nullable', 'string', 'max:50'],
        ];
    }
}
