<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;

class StoreTodoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => is_string($this->input('title')) ? trim($this->input('title')) : $this->input('title'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'due_date' => ['nullable', 'date_format:Y-m-d'],
            'due_time' => ['nullable', 'date_format:H:i'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Bitte eine Bezeichnung eingeben.',
            'start_date.date_format' => 'Bitte ein gültiges Startdatum wählen.',
            'due_date.date_format' => 'Bitte ein gültiges Fälligkeitsdatum wählen.',
            'start_time.date_format' => 'Bitte eine gültige Uhrzeit (HH:MM) eingeben.',
            'due_time.date_format' => 'Bitte eine gültige Uhrzeit (HH:MM) eingeben.',
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                [$start, $due] = [$this->startsAt(), $this->dueAt()];

                if ($start !== null && $due !== null && $due->lt($start)) {
                    $validator->errors()->add('due_date', '„Bis wann“ darf nicht vor „Wann“ liegen.');
                }
            },
        ];
    }

    /**
     * Validierte Eingaben als Model-Attribute.
     *
     * @return array<string, mixed>
     */
    public function todoAttributes(): array
    {
        return [
            'title' => $this->validated('title'),
            'starts_at' => $this->startsAt(),
            'start_has_time' => $this->filled('start_date') && $this->filled('start_time'),
            'due_at' => $this->dueAt(),
            'due_has_time' => $this->filled('due_date') && $this->filled('due_time'),
        ];
    }

    private function startsAt(): ?Carbon
    {
        return $this->combine($this->input('start_date'), $this->input('start_time'));
    }

    private function dueAt(): ?Carbon
    {
        return $this->combine($this->input('due_date'), $this->input('due_time'));
    }

    private function combine(mixed $date, mixed $time): ?Carbon
    {
        if (! is_string($date) || $date === '') {
            return null;
        }

        $value = Carbon::createFromFormat('Y-m-d', $date)->startOfDay();

        return is_string($time) && $time !== '' ? $value->setTimeFromTimeString($time) : $value;
    }
}
