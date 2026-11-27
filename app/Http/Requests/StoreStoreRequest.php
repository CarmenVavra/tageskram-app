<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->input('name')) ? trim($this->input('name')) : $this->input('name'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:60', Rule::unique('stores', 'name')->where('user_id', $this->user()?->id)],
            'color' => ['nullable', Rule::in(array_map('strval', config('tageskram.store_hues')))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Bitte einen Namen eingeben.',
            'name.unique' => 'Ein Geschäft mit diesem Namen gibt es bereits.',
            'color.in' => 'Bitte eine der vorgegebenen Farben wählen.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function storeAttributes(): array
    {
        return [
            'name' => $this->validated('name'),
            'color' => $this->validated('color') ?? (string) config('tageskram.default_store_hue'),
        ];
    }
}
