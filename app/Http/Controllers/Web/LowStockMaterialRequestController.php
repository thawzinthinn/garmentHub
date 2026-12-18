<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LowStockMaterialRequestController extends Controller
{
    public function createRequest(Request $request, string $roleSlug, int $material): View
    {
        $stock = $this->accessibleMaterial($request, $material);
        $suggestedQuantity = $request->query('quantity');
        $suggestedQuantity = is_numeric($suggestedQuantity) && (float) $suggestedQuantity > 0
            ? (float) $suggestedQuantity
            : '';

        return view('role.low-stock-requests.create', [
            'material' => $stock,
            'suggestedQuantity' => $suggestedQuantity,
            'roleSlug' => $roleSlug,
        ]);
    }

    public function storeRequest(Request $request, string $roleSlug, int $material): RedirectResponse
    {
        $data = $request->validate([
            'requested_quantity' => ['required', 'numeric', 'gt:0', 'max:999999999'],
            'needed_by' => ['required', 'date', 'after_or_equal:today'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $stock = $this->accessibleMaterial($request, $material);

        DB::table('low_stock_material_requests')->insert([
            'raw_material_id' => $stock->id,
            'business_owner_id' => $stock->business_owner_id,
            'employee_id' => $request->user()->getKey(),
            'stock_at_request' => $stock->total_stock,
            'requested_quantity' => $data['requested_quantity'],
            'needed_by' => $data['needed_by'],
            'note' => $data['note'] ?? null,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('role.raw-materials.index', ['roleSlug' => $roleSlug])
            ->with('status', 'Low stock request sent to the Business Owner.');
    }

    public function alertsIndex(Request $request, string $roleSlug): View
    {
        $requests = $this->ownerRequests((int) $request->user()->getKey())
            ->orderByDesc('low_requests.created_at')
            ->get([
                'low_requests.id', 'low_requests.stock_at_request', 'low_requests.requested_quantity',
                'low_requests.needed_by', 'low_requests.note', 'low_requests.status', 'low_requests.created_at',
                'materials.material_name', 'materials.material_code', 'employees.first_name as employee_first_name',
                'employees.middle_name as employee_middle_name', 'employees.last_name as employee_last_name',
                'units.unit_symbol', 'units.unit_name',
            ]);

        return view('role.low-stock-requests.index', [
            'requests' => $requests->map(fn ($item): array => $this->present($item))->all(),
            'roleSlug' => $roleSlug,
        ]);
    }

    public function requestDetails(Request $request, string $roleSlug, int $requestId): View
    {
        $item = $this->ownerRequests((int) $request->user()->getKey())
            ->where('low_requests.id', $requestId)
            ->first([
                'low_requests.id', 'low_requests.stock_at_request', 'low_requests.requested_quantity',
                'low_requests.needed_by', 'low_requests.note', 'low_requests.status', 'low_requests.created_at',
                'materials.material_name', 'materials.material_code', 'materials.id as material_id',
                'materials.total_stock', 'employees.first_name as employee_first_name',
                'employees.middle_name as employee_middle_name', 'employees.last_name as employee_last_name',
                'units.unit_symbol', 'units.unit_name',
            ]);
        abort_unless($item, 404);

        return view('role.low-stock-requests.show', [
            'requestItem' => $this->present($item) + ['material_id' => (int) $item->material_id, 'current_stock' => (float) $item->total_stock],
            'roleSlug' => $roleSlug,
        ]);
    }

    public function toMarketplace(Request $request, string $roleSlug, int $requestId): RedirectResponse
    {
        $item = $this->ownerRequests((int) $request->user()->getKey())
            ->where('low_requests.id', $requestId)
            ->first(['low_requests.id', 'materials.id as material_id']);
        abort_unless($item, 404);

        DB::table('low_stock_material_requests')->where('id', $item->id)->update([
            'status' => 'sourcing',
            'updated_at' => now(),
        ]);

        return redirect()->route('supplier.marketplace.index', [
            'roleSlug' => $roleSlug,
            'material' => $item->material_id,
        ]);
    }

    private function accessibleMaterial(Request $request, int $materialId): object
    {
        $employeeId = (int) $request->user()->getKey();

        return DB::table('raw_materials as materials')
            ->leftJoin('measurement_units as units', 'units.id', '=', 'materials.measurement_unit_id')
            ->where('materials.id', $materialId)
            ->where(function ($query) use ($employeeId): void {
                $query->where('materials.business_owner_id', $employeeId)
                    ->orWhere(function ($employeeMaterials) use ($employeeId): void {
                        $employeeMaterials
                            ->whereIn('materials.business_owner_id', DB::table('business_access_requests as access_requests')
                                ->join('master_data_items as statuses', 'statuses.id', '=', 'access_requests.request_status_id')
                                ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
                                ->where('access_requests.user_id', $employeeId)
                                ->where('categories.key', 'status')
                                ->where('statuses.key', 'approved')
                                ->whereNotNull('access_requests.business_owner_id')
                                ->select('access_requests.business_owner_id'))
                            ->whereExists(function ($assignments) use ($employeeId): void {
                                $assignments->selectRaw('1')
                                    ->from('employee_task_assignments')
                                    ->whereColumn('employee_task_assignments.task_id', 'materials.id')
                                    ->where('employee_task_assignments.task_type', 'raw_material')
                                    ->where('employee_task_assignments.employee_id', $employeeId);
                            });
                    });
            })
            ->first([
                'materials.id', 'materials.business_owner_id', 'materials.material_name', 'materials.material_code',
                'materials.total_stock', 'materials.reorder_level', 'units.unit_symbol', 'units.unit_name',
            ]) ?? abort(404);
    }

    private function ownerRequests(int $ownerId)
    {
        return DB::table('low_stock_material_requests as low_requests')
            ->join('raw_materials as materials', 'materials.id', '=', 'low_requests.raw_material_id')
            ->join('users as employees', 'employees.id', '=', 'low_requests.employee_id')
            ->leftJoin('measurement_units as units', 'units.id', '=', 'materials.measurement_unit_id')
            ->where('low_requests.business_owner_id', $ownerId);
    }

    private function present(object $item): array
    {
        $employee = trim(implode(' ', array_filter([
            $item->employee_first_name, $item->employee_middle_name, $item->employee_last_name,
        ])));

        return [
            'id' => (int) $item->id,
            'material' => $item->material_name,
            'code' => $item->material_code,
            'unit' => $item->unit_symbol ?: $item->unit_name ?: '',
            'employee' => $employee ?: 'Employee',
            'stock_at_request' => (float) $item->stock_at_request,
            'requested_quantity' => (float) $item->requested_quantity,
            'needed_by' => $item->needed_by,
            'note' => $item->note,
            'status' => $item->status,
            'created_at' => $item->created_at,
        ];
    }
}
