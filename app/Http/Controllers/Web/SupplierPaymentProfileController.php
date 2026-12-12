<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveSupplierPaymentProfileRequest;
use App\Models\SupplierPaymentProfile;
use App\Services\SupplierPaymentProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierPaymentProfileController extends Controller
{
    public function __construct(private readonly SupplierPaymentProfileService $profiles)
    {
        parent::__construct($profiles);
    }

    public function create($roleSlug = ''): View|RedirectResponse
    {
        $this->authorize('create', SupplierPaymentProfile::class);

        return view('supplier.payment_profiles.create', [
            'profileData' => $this->profiles->profileDataForUser((int) request()->user()->getKey(), null, false),
            'roleSlug' => (string) $roleSlug,
        ]);
    }

    public function store(Request $request, $roleSlug = ''): RedirectResponse
    {
        /** @var SaveSupplierPaymentProfileRequest $profileRequest */
        $profileRequest = app(SaveSupplierPaymentProfileRequest::class);
        $this->authorize('create', SupplierPaymentProfile::class);
        $profile = $this->profiles->saveForUser(
            (int) $profileRequest->user()->getKey(),
            $profileRequest->validated(),
            $profileRequest->file('payment_image')
        );

        return redirect()->route('supplier.payment_profiles.show', [
            'roleSlug' => $roleSlug, 'profile' => $profile->getKey(),
        ])->with('success', __('Supplier payment profile created.'));
    }

    public function show($roleSlug = '', $profile = ''): View
    {
        $paymentProfile = $this->profiles->findOwned((int) request()->user()->getKey(), $profile);
        $this->authorize('view', $paymentProfile);

        return view('supplier.payment_profiles.show', [
            'profile' => $paymentProfile,
            'profileData' => $this->profiles->profileDataForUser((int) request()->user()->getKey(), (int) $profile),
            'roleSlug' => (string) $roleSlug,
        ]);
    }

    public function edit($roleSlug = '', $profile = ''): View
    {
        $paymentProfile = $this->profiles->findOwned((int) request()->user()->getKey(), $profile);
        $this->authorize('update', $paymentProfile);

        return view('supplier.payment_profiles.edit', [
            'profile' => $paymentProfile,
            'profileData' => $this->profiles->profileDataForUser((int) request()->user()->getKey(), (int) $profile),
            'roleSlug' => (string) $roleSlug,
        ]);
    }

    public function update(Request $request, $roleSlug = '', $profile = ''): RedirectResponse
    {
        /** @var SaveSupplierPaymentProfileRequest $profileRequest */
        $profileRequest = app(SaveSupplierPaymentProfileRequest::class);
        $paymentProfile = $this->profiles->findOwned((int) $profileRequest->user()->getKey(), $profile);
        $this->authorize('update', $paymentProfile);

        $updated = $this->profiles->saveForUser(
            (int) $profileRequest->user()->getKey(),
            $profileRequest->validated(),
            $profileRequest->file('payment_image'),
            (int) $profile
        );

        return redirect()->route('supplier.payment_profiles.show', [
            'roleSlug' => $roleSlug, 'profile' => $updated->getKey(),
        ])->with('success', __('Supplier payment profile updated.'));
    }
}
