<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TransportationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'source' => ['required', 'string', 'max:191'],
            'middle_point' => ['nullable', 'string', 'max:191'],
            'destination' => ['required', 'string', 'max:191'],
            'cost' => ['nullable', 'string', 'max:64'],
        ];
    }
}
