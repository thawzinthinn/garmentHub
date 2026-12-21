<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\RecordMaterialUsageRequest;
use App\Http\Requests\RecordProductionProgressRequest;
use App\Services\ProductionPlans;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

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

    public function index(): View|\Illuminate\Http\JsonResponse
    {
        $this->authorize('viewAny', $this->plans->getModelInstance()::class);

        if (request()->user()->can('view production tasks')
            && ! request()->user()->can('view manufacturing')) {
            return view('employee.production_tasks', [
                'plans' => $this->plans->forEmployee((int) request()->user()->getKey()),
            ]);
        }

        return parent::index();
    }

    public function destroy($id = null): RedirectResponse
    {
        $plan = (int) request()->route('plan');
        $roleSlug = (string) request()->route('roleSlug');
        $productionPlan = $this->plans->findById($plan);
        $this->authorize('delete', $productionPlan);
        $this->plans->delete($plan);

        return redirect()->route('role.production-plans.index', ['roleSlug' => $roleSlug])
            ->with('success', 'Production plan deleted successfully.');
    }

    public function showPlan(string $roleSlug, string $plan)
    {
        $data = $this->plans->findById((int) $plan);
        $this->authorize('view', $data);

        $materialUsage = (int) auth()->id() === (int) $data->employee_id
            ? collect($this->plans->materialUsageForEmployee((int) auth()->id()))->firstWhere('id', (int) $plan)
            : null;

        return view($this->getBladePath(), compact('data', 'materialUsage'));
    }

    public function recordOutput(Request $request, string $roleSlug, string $plan): RedirectResponse
    {
        abort_unless($request->user()->can('view production tasks'), 403);
        $data = $request->validate([
            'work_date' => ['required', 'date', 'after_or_equal:today'],
            'quantity_completed' => ['required', 'integer', 'min:1'],
        ]);

        $this->plans->recordDailyOutput(
            (int) $plan,
            (int) $request->user()->getKey(),
            $data['work_date'],
            $data['quantity_completed']
        );

        return redirect()->route('role.production-plans.show', [
            'roleSlug' => $roleSlug,
            'plan' => $plan,
        ])->with('status', 'Daily production output recorded.');
    }

    public function recordMaterialUsage(RecordMaterialUsageRequest $request, string $roleSlug, string $plan): RedirectResponse
    {
        $data = $request->validated();

        $this->plans->recordMaterialUsage((int) $plan, (int) $request->user()->getKey(), (int) $data['material_index'], (float) $data['quantity'], $data['used_on'], $data['notes'] ?? null);

        return redirect()->route('role.production-plans.show', ['roleSlug' => $roleSlug, 'plan' => $plan])
            ->with('status', 'Material usage recorded.');
    }

    public function recordProgress(RecordProductionProgressRequest $request, string $roleSlug, string $plan): RedirectResponse
    {
        $data = $request->validated();
        $materialUsage = collect($data['material_usage'] ?? [])
            ->map(fn ($quantity): float => (float) ($quantity ?? 0))
            ->all();

        $this->plans->recordProductionProgress(
            (int) $plan,
            (int) $request->user()->getKey(),
            $data['work_date'] ?? null,
            isset($data['quantity_completed']) ? (int) $data['quantity_completed'] : null,
            $data['used_on'] ?? null,
            $materialUsage,
            $data['notes'] ?? null,
            $data['stock_material'] ?? []
        );

        return redirect()->route('role.production-plans.show', ['roleSlug' => $roleSlug, 'plan' => $plan])
            ->with('status', 'Production progress and material usage saved.');
    }
}
