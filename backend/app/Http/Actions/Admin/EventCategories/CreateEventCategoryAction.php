<?php

declare(strict_types=1);

namespace HiEvents\Http\Actions\Admin\EventCategories;

use HiEvents\Http\Actions\BaseAction;
use HiEvents\Http\Request\EventCategory\UpsertEventCategoryRequest;
use HiEvents\Models\EventCategory;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class CreateEventCategoryAction extends BaseAction
{
    public function __invoke(UpsertEventCategoryRequest $request): JsonResponse
    {
        $this->requireSuperAdmin();

        $category = EventCategory::create([
            ...$request->validated(),
            'sort_order' => $request->validated('sort_order') ?? ((int) EventCategory::query()->max('sort_order') + 10),
        ]);

        return $this->jsonResponse(
            ['data' => GetAllEventCategoriesAdminAction::format($category)],
            Response::HTTP_CREATED,
        );
    }
}
