<?php

declare(strict_types=1);

namespace HiEvents\Http\Actions\Common;

use HiEvents\Http\Actions\Admin\EventCategories\GetAllEventCategoriesAdminAction;
use HiEvents\Http\Actions\BaseAction;
use HiEvents\Models\EventCategory;
use Illuminate\Http\JsonResponse;

class GetEventCategoriesPublicAction extends BaseAction
{
    public function __invoke(): JsonResponse
    {
        $data = EventCategory::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
            ->map(fn (EventCategory $c) => [
                'key' => $c->key,
                'name' => $c->name,
                'emoji' => $c->emoji,
                'terminology' => $c->terminology,
            ]);

        return $this->jsonResponse(['data' => $data]);
    }
}
