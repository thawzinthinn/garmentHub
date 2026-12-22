<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\FinishedGoods;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FinishedGoodsController extends Controller
{
    public function __construct(FinishedGoods $goods)
    {
        parent::__construct($goods);
    }

    public function index()
    {
        $roleSlug = (string) request()->route('roleSlug');
        $user = request()->user();

        if (\Illuminate\Support\Str::beforeLast($roleSlug, '--') === 'business-owner') {
            abort_unless($user->can('view inventory') || $user->can('view finished goods'), 403);
            $availableVariants = app(\App\Services\SalesRecords::class)
                ->availableVariantsForOwner((int) $user->getKey());

            return view('business_owner.finished_goods', [
                'finishedGoods' => app(\App\Services\ProductionPlans::class)->finishedGoodsForOwner((int) $user->getKey()),
                'availableFinishedGoodsStock' => collect($availableVariants)->sum('stock'),
                'roleSlug' => $roleSlug,
            ]);
        }

        abort_unless($user->can('view finished goods'), 403);
        return parent::index();
    }

    public function transfer(Request $request, string $roleSlug, string $plan): RedirectResponse
    {
        abort_unless($request->user()->can('view finished goods'), 403);
        $this->service->transferCompletedPlan((int) $plan, (int) $request->user()->getKey());

        return redirect()->route('role.production-plans.show', ['roleSlug' => $roleSlug, 'plan' => $plan])
            ->with('status', 'Completed finished goods transferred to the business owner.');
    }

    public function productHistory(Request $request, string $roleSlug, string $productKey)
    {
        abort_unless($request->user()->can('view finished goods'), 403);
        $data = $this->service->productHistoryForEmployee((int) $request->user()->getKey(), $productKey);
        abort_unless($data, 404);
        return view('role.finished-goods.product-history', $data);
    }

    public function respond(Request $request, string $roleSlug, string $plan, string $decision): RedirectResponse
    {
        $user = $request->user();
        abort_unless(
            \Illuminate\Support\Str::beforeLast($roleSlug, '--') === 'business-owner'
            && ($user->can('view inventory') || $user->can('view finished goods')),
            403
        );

        abort_unless(in_array($decision, ['accept', 'reject'], true), 404);
        app(\App\Services\ProductionPlans::class)->respondToFinishedGoodsTransfer(
            (int) $plan,
            (int) $user->getKey(),
            $decision === 'accept' ? 'accepted' : 'rejected'
        );

        return redirect()->route('role.finished-goods.index', ['roleSlug' => $roleSlug])
            ->with('status', 'Finished goods transfer ' . ($decision === 'accept' ? 'accepted.' : 'rejected.'));
    }
}
