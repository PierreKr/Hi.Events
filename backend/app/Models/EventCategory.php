<?php

declare(strict_types=1);

namespace HiEvents\Models;

use HiEvents\DomainObjects\Enums\ProductTerminology;
use Illuminate\Support\Facades\Cache;

class EventCategory extends BaseModel
{
    public const CACHE_KEY = 'event_categories.active';

    public const FALLBACK_KEY = 'OTHER';

    protected function getFillableFields(): array
    {
        return ['key', 'name', 'emoji', 'terminology', 'sort_order', 'is_active'];
    }

    protected function getCastMap(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /** @return array<int, string> keys of all categories that can currently be assigned to events */
    public static function activeKeys(): array
    {
        return self::query()->where('is_active', true)->pluck('key')->all();
    }

    public static function defaultKey(): string
    {
        $keys = self::activeKeys();

        return in_array(self::FALLBACK_KEY, $keys, true) ? self::FALLBACK_KEY : ($keys[0] ?? self::FALLBACK_KEY);
    }

    public static function terminologyNames(): array
    {
        return array_map(static fn (ProductTerminology $t) => $t->name, ProductTerminology::cases());
    }

    protected static function booted(): void
    {
        $flush = static fn () => Cache::forget(self::CACHE_KEY);
        static::saved($flush);
        static::deleted($flush);
    }
}
