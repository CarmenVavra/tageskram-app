<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

/**
 * Datensätze gehören einem Konto: Angemeldete sehen und ändern nur ihre eigenen
 * (gilt auch für Route-Model-Binding → fremde IDs liefern 404). Neue Datensätze
 * bekommen automatisch das angemeldete Konto.
 *
 * @mixin Model
 */
trait BelongsToUser
{
    public static function bootBelongsToUser(): void
    {
        static::addGlobalScope('user', function (Builder $query): void {
            if (Auth::hasUser()) {
                $query->where($query->qualifyColumn('user_id'), Auth::id());
            }
        });

        static::creating(function (Model $model): void {
            if ($model->getAttribute('user_id') === null && Auth::hasUser()) {
                $model->setAttribute('user_id', Auth::id());
            }
        });
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
