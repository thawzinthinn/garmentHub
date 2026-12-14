<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ProductionPlans;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductionPlanController extends Controller
{
    private readonly ProductionPlans $plans;

    public function __construct(ProductionPlans $plans)
    {
        parent::__construct($plans);
        $this->plans = $plans;
    }

    public function createPage()
    {
        $model = $this->plans->getModelInstance();
        $this->authorize('create', $model::class);

        return view($this->getBladePath(), $this->plans->getCreateData());
    }

    public function recordOutput(Request $request, string $roleSlug, string $plan): RedirectResponse
    {
        abort_unless($request->user()->can('view production tasks'), 403);
        $data = $request->validate([
            'work_date' => ['required', 'date', 'before_or_equal:today'],
            'quantity_completed' => ['required', 'integer', 'min:1'],
        ]);

        $this->plans->recordDailyOutput(
            (int) $plan,
            (int) $request->user()->getKey(),
            $data['work_date'],
            $data['quantity_completed']
        );

        return redirect()->route('role.module', [
            'roleSlug' => $roleSlug,
            'module' => 'production-tasks',
        ])->with('status', 'Daily production output recorded.');
    }

    public function recordMaterialUsage(Request $request, string $roleSlug, string $plan): RedirectResponse
    {
        abort_unless($request->user()->can('record material usage'), 403);
        $data = $request->validate([
            'material_index' => ['required', 'integer', 'min:0'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'used_on' => ['required', 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->plans->recordMaterialUsage((int) $plan, (int) $request->user()->getKey(), (int) $data['material_index'], (float) $data['quantity'], $data['used_on'], $data['notes'] ?? null);

        return redirect()->route('role.module', ['roleSlug' => $roleSlug, 'module' => 'raw-materials'])
            ->with('status', 'Material usage recorded.');
    }
}
