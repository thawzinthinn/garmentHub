<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use App\Models\Address;
use App\Models\Country;
use App\Models\Ward;
use App\Models\District;
use App\Models\State;
use App\Models\Township;
use App\Support\AdminDashboardAccess;
use App\Services\DashboardService;
use App\Services\AccessRequests;
use App\Traits\HasMedia;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfileController extends Controller
{
    use AuthorizesRequests;
    use HasMedia;

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View|RedirectResponse
    {
        $this->authorize('view', $request->user());

        if ($redirect = $this->legacyProfileRedirect($request)) {
            return $redirect;
        }

        $user = $request->user();
        if ($user->account_type === 'employee') {
            $employeeAccessStatus = app(DashboardService::class)
                ->employeeBusinessAccessStatus((int) $user->getKey());

            if ($employeeAccessStatus !== 'approved') {
                return view('dashboards.employee-pending', [
                    'employeeApprovalPending' => true,
                    'employeeApprovalStatus' => $employeeAccessStatus,
                    'employeeAvailableBusinessOwners' => in_array($employeeAccessStatus, ['rejected', 'removed'], true)
                        ? app(AccessRequests::class)->availableBusinessOwnersForEmployee((int) $user->getKey())
                        : [],
                ]);
            }
        }

        $user->loadMissing(['roles', 'media']);

        // Personal addresses
        $addresses = $user->addresses()
            ->with(['country', 'state', 'district', 'township', 'ward'])
            ->latest()
            ->get();

        $editingAddressId = $request->query('edit_address');

        $address = $editingAddressId
            ? $user->addresses()->findOrFail($editingAddressId)
            : new Address();

        $countryId = old('country_id', $address->country_id);
        $stateId = old('state_id', $address->state_id);
        $districtId = old('district_id', $address->district_id);
        $townshipId = old('township_id', $address->township_id);

        // Role checks
        $isSupplier = $user->hasRole('Supplier');
        $isBusinessOwner = $user->hasRole('Business Owner');
        $isEmployee = $user->hasRole('Production Manager');
        $isPlatformAdmin = $user->hasRole('Platform Admin');

        // Supplier profile
        $supplierProfile = null;

        if ($isSupplier) {
            $supplierProfile = DB::table('supplier_profiles as sp')
                ->leftJoin(
                    'master_data_items as status',
                    'status.id',
                    '=',
                    'sp.supplier_status_id'
                )
                ->where('sp.user_id', $user->id)
                ->select([
                    'sp.id',
                    'sp.supplier_name',
                    'sp.supplier_code',
                    'sp.description',
                    'status.label as status_label',
                ])
                ->first();
        }

        // Businesses owned by this user
        $ownedBusinesses = collect();

        if ($isBusinessOwner) {
            $ownedBusinesses = DB::table('businesses as b')
                ->leftJoin(
                    'master_data_items as status',
                    'status.id',
                    '=',
                    'b.business_status_id'
                )
                ->where('b.owner_user_id', $user->id)
                ->select([
                    'b.id',
                    'b.business_name',
                    'b.business_code',
                    'b.description',
                    'b.business_email',
                    'b.business_phone',
                    'status.label as status_label',
                ])
                ->orderBy('b.business_name')
                ->get();
        }

        // Employee business memberships
        $employeeMemberships = collect();

        if ($isEmployee) {
            $employeeMemberships = DB::table('business_memberships as bm')
                ->join('businesses as b', 'b.id', '=', 'bm.business_id')
                ->join('roles as r', 'r.id', '=', 'bm.business_role_id')
                ->leftJoin(
                    'master_data_items as status',
                    'status.id',
                    '=',
                    'bm.membership_status_id'
                )
                ->where('bm.user_id', $user->id)
                ->select([
                    'bm.id',
                    'bm.joined_at',
                    'bm.left_at',
                    'b.business_name',
                    'b.business_code',
                    'r.name as business_role',
                    'status.label as status_label',
                ])
                ->orderByDesc('bm.created_at')
                ->get();
        }

        return view('profile.edit', [
            'user' => $user,

            // Existing personal profile data
            'addresses' => $addresses,
            'countries' => Country::query()->orderBy('name')->get(),

            'locationOptions' => [
                'state_id' => $countryId
                    ? State::where('country_id', $countryId)->orderBy('name')->get()
                    : collect(),

                'district_id' => $stateId
                    ? District::where('state_id', $stateId)->orderBy('name')->get()
                    : collect(),

                'township_id' => $districtId
                    ? Township::where('district_id', $districtId)->orderBy('name')->get()
                    : collect(),

                'ward_id' => $townshipId
                    ? Ward::where('township_id', $townshipId)->orderBy('name')->get()
                    : collect(),
            ],

            'address' => $address,
            'roleDashboard' => $request->routeIs('role.profile'),

            // Role-specific information
            'isSupplier' => $isSupplier,
            'isBusinessOwner' => $isBusinessOwner,
            'isEmployee' => $isEmployee,
            'isPlatformAdmin' => $isPlatformAdmin,

            'supplierProfile' => $supplierProfile,
            'ownedBusinesses' => $ownedBusinesses,
            'employeeMemberships' => $employeeMemberships,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request, ?string $roleSlug = null): RedirectResponse
    {
        if ($redirect = $this->legacyProfileRedirect($request)) {
            return $redirect;
        }

        $this->authorize('update', $request->user());

        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        if ($request->filled('supplier_name') && $request->user()->hasRole('Supplier')) {
            $supplierProfile = DB::table('supplier_profiles')
                ->where('user_id', $request->user()->id);

            if ($supplierProfile->exists()) {
                $validated = $request->validated();
                $supplierProfile->update([
                    'supplier_name' => $validated['supplier_name'],
                    'description' => $validated['description'] ?? null,
                    'updated_at' => now(),
                ]);
            }
        }

        return Redirect::to($this->profileUrl($roleSlug))->with('status', 'profile-updated');
    }


    /**
     * Update the logged-in supplier's profile information.
     */
    public function updateSupplierProfile(
        Request $request,
        ?string $roleSlug = null
    ): RedirectResponse {
        if ($redirect = $this->legacyProfileRedirect($request)) {
            return $redirect;
        }

        $user = $request->user();

        $this->authorize('update', $user);

        // Only Supplier accounts can update supplier information.
        abort_unless($user->hasRole('Supplier'), 403);

        $validated = $request->validate([
            'supplier_name' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        $supplierProfile = DB::table('supplier_profiles')
            ->where('user_id', $user->id);

        if (!$supplierProfile->exists()) {
            return Redirect::to($this->profileUrl($roleSlug))
                ->withErrors([
                    'supplier_profile' => 'Supplier profile not found.',
                ]);
        }

        $supplierProfile->update([
            'supplier_name' => $validated['supplier_name'],
            'description' => $validated['description'] ?? null,
            'updated_at' => now(),
        ]);

        return Redirect::to($this->profileUrl($roleSlug))
            ->with('status', 'supplier-profile-updated');
    }


    public function updateImage(Request $request, ?string $roleSlug = null): RedirectResponse
    {
        if ($redirect = $this->legacyProfileRedirect($request)) {
            return $redirect;
        }

        $user = $request->user();
        $this->authorize('update', $user);

        $validated = $request->validate([
            'image' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $this->updateMedia($user, $validated['image']);

        return Redirect::to($this->profileUrl($roleSlug))->with('status', 'profile-image-updated');
    }

    public function deleteImage(Request $request, ?string $roleSlug = null): RedirectResponse
    {
        if ($redirect = $this->legacyProfileRedirect($request)) {
            return $redirect;
        }

        $user = $request->user();
        $this->authorize('update', $user);

        $this->deleteMedia($user);

        return Redirect::to($this->profileUrl($roleSlug))->with('status', 'profile-image-removed');
    }

    public function image(Request $request, User $user): StreamedResponse
    {
        $this->authorize('view', $user);

        $media = $user->profileImage();
        if (!$media || !Storage::disk('private')->exists($media->url)) {
            abort(404);
        }

        return Storage::disk('private')->response(
            $media->url,
            $media->original_filename,
            ['Cache-Control' => 'private, max-age=3600']
        );
    }

    public function supplierImage(User $user): StreamedResponse
    {
        abort_unless(
            DB::table('supplier_profiles')->where('user_id', $user->id)->exists(),
            404
        );

        $media = $user->profileImage();
        if (!$media || !Storage::disk('private')->exists($media->url)) {
            abort(404);
        }

        return Storage::disk('private')->response(
            $media->url,
            $media->original_filename,
            ['Cache-Control' => 'public, max-age=3600']
        );
    }

    public function businessOwnerImage(User $user): StreamedResponse
    {
        abort_unless(
            $user->account_type === 'business_owner' || $user->hasRole('business_owner'),
            404
        );

        $media = $user->profileImage();
        if (!$media || !Storage::disk('private')->exists($media->url)) {
            abort(404);
        }

        return Storage::disk('private')->response(
            $media->url,
            $media->original_filename,
            ['Cache-Control' => 'public, max-age=3600']
        );
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request, ?string $roleSlug = null): RedirectResponse
    {
        if ($redirect = $this->legacyProfileRedirect($request)) {
            return $redirect;
        }

        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        $this->authorize('delete', $user);

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    private function profileUrl(?string $roleSlug): string
    {
        return $roleSlug
            ? route('role.profile', ['roleSlug' => $roleSlug])
            : AdminDashboardAccess::profileUrlFor(request()->user());
    }

    private function legacyProfileRedirect(Request $request): ?RedirectResponse
    {
        if (!$request->routeIs('profile.*')) {
            return null;
        }

        $role = AdminDashboardAccess::activeRole($request->user());

        return $role
            ? Redirect::to(route('role.profile', ['roleSlug' => AdminDashboardAccess::slugFor($role)]), 307)
            : null;
    }
}
