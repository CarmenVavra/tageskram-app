<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\TransactionType;
use App\Support\Money;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => is_string($this->input('title')) ? trim($this->input('title')) : $this->input('title'),
            'store_id' => $this->input('store_id') === '' ? null : $this->input('store_id'),
            'category' => $this->input('category') === '' ? null : $this->input('category'),
            'booked_at' => $this->input('booked_at') ?: today()->toDateString(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $categories = array_values(array_unique(array_merge(...array_values(config('tageskram.categories')))));

        return [
            'type' => ['required', Rule::enum(TransactionType::class)],
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', function (string $attribute, mixed $value, Closure $fail): void {
                if (Money::parse($value) === null) {
                    $fail('Bitte einen gültigen Betrag größer 0 eingeben.');
                }
            }],
            'booked_at' => ['required', 'date_format:Y-m-d'],
            'category' => ['nullable', 'string', Rule::in($categories)],
            'store_id' => ['nullable', 'integer', Rule::exists('stores', 'id')->where('user_id', $this->user()?->id)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Bitte eine Bezeichnung eingeben.',
            'amount.required' => 'Bitte einen Betrag eingeben.',
            'booked_at.required' => 'Bitte ein Datum wählen.',
            'booked_at.date_format' => 'Bitte ein gültiges Datum wählen.',
            'type.required' => 'Bitte Einnahme oder Ausgabe wählen.',
            'store_id.exists' => 'Dieses Geschäft gibt es nicht mehr.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function transactionAttributes(): array
    {
        $type = TransactionType::from($this->validated('type'));

        return [
            'type' => $type,
            'title' => $this->validated('title'),
            'amount_cents' => Money::parse($this->validated('amount')),
            'booked_at' => $this->validated('booked_at'),
            'category' => $this->validated('category'),
            // Geschäfte gibt es nur bei Ausgaben
            'store_id' => $type === TransactionType::Expense && $this->validated('store_id') !== null
                ? (int) $this->validated('store_id')
                : null,
        ];
    }
}
