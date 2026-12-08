<?php

declare(strict_types=1);

namespace HiEvents\Http\Actions\Admin\EventCategories;

use HiEvents\Http\Actions\BaseAction;
use HiEvents\Http\Request\EventCategory\UpsertEventCategoryRequest;
use HiEvents\Models\EventCategory;
use Illuminate\Http\JsonResponse;

class UpdateEventCategoryAction extends BaseAction
{
    public function __invoke(UpsertEventCategoryRequest $request, int $eventCategoryId): JsonResponse
    {
        $this->requireSuperAdmin();

        $category = EventCategory::query()->findOrFail($eventCategoryId);

        if ($category->key === EventCategory::FALLBACK_KEY && ! $request->validated('is_active')) {
            return $this->errorResponse(__('The fallback category cannot be deactivated.'), 422);
        }

        $category->update([
            ...$request->safe()->except('key'),
            'sort_order' => $request->validated('sort_order') ?? $category->sort_order,
        ]);

        return $this->jsonResponse(['data' => GetAllEventCategoriesAdminAction::format($category->refresh())]);
    }
}
