<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\AccessRequests;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccessRequestController extends Controller
{
    public function __construct(AccessRequests $requests)
    {
        parent::__construct($requests);
    }

    /**
     * Join requests are stored against the owner account, so render them from
     * the owner-scoped request query instead of the generic cached resource
     * listing used by Controller::index().
     */
    public function index(): View
    {
        $modelClass = $this->service->getModelInstance()::class;
        $this->authorize('viewAny', $modelClass);

        return view($this->getBladePath(), [
            'accessRequests' => $this->service->getIndexData()['accessRequests'],
            'roleSlug' => (string) request()->route('roleSlug'),
        ]);
    }

    public function review(Request $request, string $roleSlug, int $accessRequest): JsonResponse
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
        ]);

        $this->service->reviewRequest(
            $accessRequest,
            (int) $request->user()->getKey(),
            $validated['decision']
        );

        return response()->json(['message' => 'Join request ' . $validated['decision'] . '.']);
    }

    public function requestToJoin(Request $request): RedirectResponse
    {
        $user = $request->user();
        $userId = (int) $user->getKey();

        abort_unless($user->account_type === 'employee', 403);
        abort_unless(
            in_array(app(DashboardService::class)->employeeBusinessAccessStatus($userId), ['not_requested', 'rejected', 'removed'], true),
            403
        );

        $validated = $request->validate([
            'business_owner_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $this->service->requestToJoin($userId, (int) $validated['business_owner_id']);

        return back()->with('status', 'Your join request was sent. Please wait for the business owner to review it.');
    }

    public function removeEmployee(Request $request, string $roleSlug, int $employee): JsonResponse
    {
        abort_unless($request->user()->can('view employees'), 403);
        $this->service->removeEmployee($employee, (int) $request->user()->getKey());

        return response()->json(['message' => 'Employee access removed.']);
    }
}
