<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\ShopStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ShopRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url', 'max:255', Rule::unique('shops', 'url')->ignore($this->route('shop'))],
            'status' => ['required', Rule::enum(ShopStatus::class)],
        ];
    }
}
