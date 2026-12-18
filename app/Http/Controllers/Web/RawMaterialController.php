<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\RawMaterials;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RawMaterialController extends Controller
{
    public function __construct(RawMaterials $materials)
    {
        parent::__construct($materials);
    }

    public function index(): JsonResponse|View
    {
        $modelClass = $this->service->getModelInstance()::class;
        $this->authorize('viewAny', $modelClass);
        $role = current_role() ?? 'guest';
        $items = $this->service->allByRole($role);
        $extraData = $this->service->getIndexData();
        $serviceName = strtolower(class_basename($this->service));
        $viewData = array_merge(
            [$serviceName => $this->formatModelData($items)],
            $extraData
        );

        return $this->isApiRequest()
            ? $this->apiResponse($viewData)
            : view($this->getBladePath(), $viewData);
    }

    public function history(Request $request, string $roleSlug, ?int $material = null): View
    {
        $filters = $request->validate([
            'material' => ['nullable', 'integer'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $materialId = $material ?? (isset($filters['material']) ? (int) $filters['material'] : null);
        $history = $this->service->stockHistoryForEmployee((int) auth()->id(), $materialId, $filters);

        return view('role.raw-materials.history', $history);
    }

    public function lowStockAlerts(Request $request, string $roleSlug): View
    {
        $materials = collect($this->service->lowStockMaterialsForEmployee((int) $request->user()->getKey()));

        return view('employee.low_stock_alerts', [
            'materials' => $materials,
            'roleSlug' => $roleSlug,
        ]);
    }
}
