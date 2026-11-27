<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Support\Money;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookShoppingItemsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'store_id' => $this->input('store_id') === '' ? null : $this->input('store_id'),
            'booked_at' => $this->input('booked_at') ?: today()->toDateString(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'item_ids' => ['required', 'array', 'min:1'],
            'item_ids.*' => ['integer', 'distinct', Rule::exists('shopping_items', 'id')->where('user_id', $this->user()?->id)],
            'amount' => ['required', function (string $attribute, mixed $value, Closure $fail): void {
                if (Money::parse($value) === null) {
                    $fail('Bitte den Kassenbetrag eingeben.');
                }
            }],
            'title' => ['nullable', 'string', 'max:255'],
            'store_id' => ['nullable', 'integer', Rule::exists('stores', 'id')->where('user_id', $this->user()?->id)],
            'category' => ['nullable', 'string', Rule::in(config('tageskram.categories.expense'))],
            'booked_at' => ['required', 'date_format:Y-m-d'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'item_ids.required' => 'Es sind keine erledigten Artikel zum Verbuchen vorhanden.',
            'amount.required' => 'Bitte den Kassenbetrag eingeben.',
        ];
    }

    /**
     * @return list<int>
     */
    public function itemIds(): array
    {
        return array_map('intval', $this->validated('item_ids'));
    }

    /**
     * @return array{amount_cents: int, title: string|null, store_id: int|null, category: string|null, booked_at: string}
     */
    public function bookingData(): array
    {
        return [
            'amount_cents' => (int) Money::parse($this->validated('amount')),
            'title' => $this->validated('title'),
            'store_id' => $this->validated('store_id') !== null ? (int) $this->validated('store_id') : null,
            'category' => $this->validated('category') ?? 'Lebensmittel',
            'booked_at' => $this->validated('booked_at'),
        ];
    }
}
