<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\WageLedger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WageLedgerController extends Controller
{
    public function __construct(WageLedger $ledger)
    {
        parent::__construct($ledger);
    }

    public function index()
    {
        $modelClass = $this->service->getModelInstance()::class;
        $this->authorize('viewAny', $modelClass);

        if (request()->user()->account_type === 'employee') {
            return view('employee.employee_wages', [
                'wages' => $this->service->entriesForEmployee((int) request()->user()->getKey()),
            ]);
        }

        // Wage rows are private to the current owner, so don't use the shared
        // role-only cache key used by the generic base index action.
        $items = $this->service->allByRole(current_role() ?? 'guest');
        $extraData = $this->service->getIndexData();
        $viewData = array_merge(
            ['wageledger' => $this->formatModelData($items)],
            $extraData
        );

        return $this->isApiRequest()
            ? $this->apiResponse($viewData)
            : view($this->getBladePath(), $viewData);
    }

    public function acceptEntry(Request $request, string $roleSlug, int $entry): RedirectResponse
    {
        $wageEntry = $this->service->employeeEntry($entry, (int) $request->user()->getKey());
        $this->authorize('accept', $wageEntry);
        $this->service->acceptForEmployee($entry, (int) $request->user()->getKey());

        return redirect()->route('role.employee-wages.index', ['roleSlug' => $roleSlug])
            ->with('success', 'Wage entry accepted.');
    }

    protected function generateResponse(array $data = [], ?string $message = null)
    {
        if ($this->isApiRequest()) {
            return $this->apiResponse($data, 200, $message);
        }

        $redirect = redirect()->route('role.employee-wages.index', [
            'roleSlug' => request()->route('roleSlug'),
        ]);

        return $message ? $redirect->with('success', $message) : $redirect;
    }

    public function updateEntry(Request $request, string $roleSlug, int $entry): RedirectResponse
    {
        $wageEntry = $this->service->findById($entry);
        $this->authorize('update', $wageEntry);

        $this->service->update($entry, $this->getValidatedData($request));

        return redirect()->route('role.employee-wages.index', ['roleSlug' => $roleSlug])
            ->with('success', 'Wage entry updated.');
    }

    public function destroyEntry(Request $request, string $roleSlug, int $entry): RedirectResponse
    {
        $wageEntry = $this->service->findById($entry);
        $this->authorize('delete', $wageEntry);
        $this->service->delete($entry);

        return redirect()->route('role.employee-wages.index', ['roleSlug' => $roleSlug])
            ->with('success', 'Wage entry deleted.');
    }
}
