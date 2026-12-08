<?php

declare(strict_types=1);

namespace HiEvents\Http\Actions\Admin\EventCategories;

use HiEvents\Http\Actions\BaseAction;
use HiEvents\Models\EventCategory;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class DeleteEventCategoryAction extends BaseAction
{
    public function __invoke(int $eventCategoryId): Response|\Illuminate\Http\JsonResponse
    {
        $this->requireSuperAdmin();

        $category = EventCategory::query()->findOrFail($eventCategoryId);

        if ($category->key === EventCategory::FALLBACK_KEY) {
            return $this->errorResponse(__('The fallback category cannot be deleted.'), 422);
        }

        if (DB::table('events')->where('category', $category->key)->exists()) {
            return $this->errorResponse(
                __('This category is used by existing events. Deactivate it instead of deleting it.'),
                409,
            );
        }

        $category->delete();

        return $this->noContentResponse();
    }
}
