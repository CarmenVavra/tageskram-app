<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Support\Money;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreShoppingItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => is_string($this->input('title')) ? trim($this->input('title')) : $this->input('title'),
            'quantity' => is_string($this->input('quantity')) ? trim($this->input('quantity')) : $this->input('quantity'),
            'store_id' => $this->input('store_id') === '' ? null : $this->input('store_id'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'store_id' => ['nullable', 'integer', Rule::exists('stores', 'id')->where('user_id', $this->user()?->id)],
            'quantity' => ['nullable', 'string', 'max:50'],
            'price' => ['nullable', 'string', 'max:20', function (string $attribute, mixed $value, Closure $fail): void {
                if (is_string($value) && trim($value) !== '' && Money::parse($value) === null) {
                    $fail('Bitte einen gültigen Betrag eingeben (z. B. 4,18).');
                }
            }],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Bitte eine Bezeichnung eingeben.',
            'store_id.exists' => 'Dieses Geschäft gibt es nicht mehr.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function itemAttributes(): array
    {
        return [
            'title' => $this->validated('title'),
            'store_id' => $this->validated('store_id') !== null ? (int) $this->validated('store_id') : null,
            'quantity' => $this->validated('quantity') ?: null,
            'price_cents' => Money::parse($this->validated('price')),
        ];
    }
}
