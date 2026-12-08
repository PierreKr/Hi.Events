<?php

declare(strict_types=1);

namespace HiEvents\Http\Actions\Admin\EventCategories;

use HiEvents\Http\Actions\BaseAction;
use HiEvents\Models\EventCategory;
use Illuminate\Http\JsonResponse;

class GetAllEventCategoriesAdminAction extends BaseAction
{
    public function __invoke(): JsonResponse
    {
        $this->requireSuperAdmin();

        $usage = \DB::table('events')->whereNull('deleted_at')
            ->selectRaw('category, count(*) as total')->groupBy('category')->pluck('total', 'category');

        $data = EventCategory::query()->orderBy('sort_order')->orderBy('id')->get()
            ->map(fn (EventCategory $c) => [...$this->format($c), 'event_count' => (int) ($usage[$c->key] ?? 0)]);

        return $this->jsonResponse(['data' => $data]);
    }

    public static function format(EventCategory $c): array
    {
        return [
            'id' => $c->id,
            'key' => $c->key,
            'name' => $c->name,
            'emoji' => $c->emoji,
            'terminology' => $c->terminology,
            'sort_order' => $c->sort_order,
            'is_active' => $c->is_active,
        ];
    }
}
