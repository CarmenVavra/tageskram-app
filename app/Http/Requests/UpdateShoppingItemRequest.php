<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\ShoppingItem;

class UpdateShoppingItemRequest extends StoreShoppingItemRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return parent::rules() + [
            'completed' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function itemAttributes(): array
    {
        $attributes = parent::itemAttributes();

        if ($this->has('completed')) {
            /** @var ShoppingItem $item */
            $item = $this->route('item');
            $attributes['completed_at'] = $this->boolean('completed') ? ($item->completed_at ?? now()) : null;
        }

        return $attributes;
    }
}
