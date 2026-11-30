<?php

declare(strict_types=1);

namespace App\Filament\Support\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Adds a cached record-count badge to a Filament relation manager tab.
 *
 * The count is cached per owner and relation, and epxires only through its Time-To-Live,
 * There is no invalidation, so the badge can be stale for up to {@see self::$badgeTtl} seconds after
 * a related record is created, changed or deleted.
 *
 * Requirements: the using class must define the Filament $relationship property,
 * and that relation must exist on the owner record.
 *
 * Do not use it where a stale number would be misleading, or where the count depends on the current user.
 * The cache key contains no user id, so users would share the same cached value.
 */
trait HasCachedCountBadge
{
    /**
     * How long, in seconds, a cached count be served before it is recounted.
     * Override this property on the relation manager to change it.
     */
    protected static int $badgeTtl = 300;

    /**
     * Returns the badge label for the relation manager tab.
     *
     * Runs a `COUNT` query on the relation instead of loading its models, and
     * caches the result under a key made of the owner's morph class, its key and
     * the relation name. Different relations on the same owner therefore never
     * share a count.
     *
     * @return string|null The count, or null when it is zero so that no badge is shown.
     */
    public static function getBadge(Model $ownerRecord, string $pageClass): ?string
    {
        $cacheKey = sprintf('badge.%s.%s.%s', $ownerRecord->getMorphClass(), $ownerRecord->getKey(), static::$relationship);

        $count = Cache::remember(key: $cacheKey, ttl: static::$badgeTtl, callback: function () use ($ownerRecord): int {
            return $ownerRecord->{static::$relationship}()->count();
        });

        return $count > 0
            ? (string) toHumanReadableNumber((int) $count)
            : null;
    }
}
