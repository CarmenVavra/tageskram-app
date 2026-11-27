<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Store;
use Illuminate\Validation\Rule;

class UpdateStoreRequest extends StoreStoreRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Store $store */
        $store = $this->route('store');

        return [
            'name' => ['required', 'string', 'max:60', Rule::unique('stores', 'name')->where('user_id', $this->user()?->id)->ignore($store->id)],
            'color' => ['nullable', Rule::in(array_map('strval', config('tageskram.store_hues')))],
        ];
    }
}
