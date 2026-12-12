<?php

namespace App\Services;

use App\Contracts\SupplierPaymentProfileInterface;
use App\Models\SupplierPaymentProfile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SupplierPaymentProfileService extends Common
{
    private readonly SupplierPaymentProfileInterface $profiles;

    public function __construct(SupplierPaymentProfileInterface $profiles)
    {
        parent::__construct($profiles);
        $this->profiles = $profiles;
    }

    public function currentForUser(int $userId): ?SupplierPaymentProfile
    {
        $supplierProfileId = $this->profiles->supplierProfileId($userId);
        return $supplierProfileId ? $this->profiles->latestForSupplier($supplierProfileId) : null;
    }

    public function getIndexData(): array
    {
        $userId = (int) request()->user()->getKey();

        return [
            'profile' => $this->currentForUser($userId),
            'profiles' => $this->allForUser($userId),
            'roleSlug' => (string) request()->route('roleSlug'),
        ];
    }

    public function allForUser(int $userId)
    {
        $supplierProfileId = $this->profiles->supplierProfileId($userId);
        return $supplierProfileId ? $this->profiles->profilesForSupplier($supplierProfileId) : collect();
    }

    public function profileDataForUser(int $userId, ?int $profileId = null, bool $useLatest = true): array
    {
        $supplierProfileId = $this->profiles->supplierProfileId($userId);
        $profile = $supplierProfileId
            ? ($profileId
                ? $this->profiles->findForSupplier($supplierProfileId, $profileId)
                : ($useLatest ? $this->profiles->latestForSupplier($supplierProfileId) : null))
            : null;

        return $this->formatProfile($profile);
    }

    public function paymentOptionsForUser(int $userId): array
    {
        return $this->allForUser($userId)
            ->map(fn (SupplierPaymentProfile $profile): array => $this->formatProfile($profile))
            ->values()
            ->all();
    }

    /** Build a server-owned snapshot of only the accounts selected for this quotation. */
    public function quotationPaymentDataForUser(int $userId, array $profileIds): array
    {
        $supplierProfileId = $this->profiles->supplierProfileId($userId);
        abort_unless($supplierProfileId, 403, 'Supplier profile not found.');

        $profileIds = array_values(array_unique(array_map('intval', $profileIds)));
        $profiles = $this->profiles->profilesByIds($supplierProfileId, $profileIds)->keyBy('id');
        if ($profiles->count() !== count($profileIds)) {
            throw ValidationException::withMessages([
                'payment_profile_ids' => __('Select only payment accounts saved to your supplier profile.'),
            ]);
        }

        $methods = [];
        $details = [];
        foreach ($profileIds as $id) {
            /** @var SupplierPaymentProfile $profile */
            $profile = $profiles->get($id);
            $formatted = $this->formatProfile($profile);
            $methods[] = $formatted['payment_name'];
            $details[(string) $id] = [
                'payment_profile_id' => $id,
                'payment_name' => $formatted['payment_name'],
                'account_holder_name' => $formatted['account_holder_name'],
                'account_number' => $formatted['account_number'],
                'qr_file' => $formatted['image_path'],
            ];
        }

        return ['payment_methods' => $methods, 'payment_details' => $details];
    }

    public function saveForUser(
        int $userId,
        array $data,
        ?UploadedFile $image = null,
        ?int $profileId = null
    ): SupplierPaymentProfile {
        $supplierProfileId = $this->profiles->supplierProfileId($userId);
        abort_unless($supplierProfileId, 403, 'Supplier profile not found.');

        $existing = $profileId ? $this->profiles->findForSupplier($supplierProfileId, $profileId) : null;
        abort_if($profileId && !$existing, 404);

        $paymentName = trim((string) ($data['payment_name'] ?? ''));
        $accountHolder = trim((string) ($data['account_holder_name'] ?? ''));
        $accountNumber = trim((string) ($data['account_number'] ?? ''));
        $duplicateName = $this->profiles->profilesForSupplier($supplierProfileId)
            ->contains(function (SupplierPaymentProfile $savedProfile) use ($paymentName, $profileId): bool {
                $savedName = $savedProfile->details['payment_name'] ?? ($savedProfile->methods[0] ?? '');
                return (int) $savedProfile->getKey() !== (int) ($profileId ?? 0)
                    && mb_strtolower(trim((string) $savedName)) === mb_strtolower($paymentName);
            });
        $currentDetails = $existing?->details ?? [];
        $imagePath = $currentDetails['qr_file'] ?? null;

        $errors = [];
        if (!$paymentName) $errors['payment_name'] = __('Enter a payment name.');
        elseif ($duplicateName) $errors['payment_name'] = __('Payment names must be unique. Add a distinguishing label for this account.');
        if (!$accountHolder) $errors['account_holder_name'] = __('Enter the account holder name.');
        if (!$accountNumber) $errors['account_number'] = __('Enter the account number.');
        if (!$image && !$imagePath) $errors['payment_image'] = __('Upload a payment image or QR code.');
        if ($errors) {
            throw ValidationException::withMessages($errors);
        }

        $newPath = $image?->store("supplier-payment-qr/{$supplierProfileId}", 'public');
        $imagePath = $newPath ?: $imagePath;
        $methods = [$paymentName];
        $details = [
            'payment_name' => $paymentName,
            'account_holder_name' => $accountHolder,
            'account_number' => $accountNumber,
            'qr_file' => $imagePath,
        ];

        try {
            return $existing
                ? $this->profiles->updateForSupplier($existing, $methods, $details)
                : $this->profiles->createForSupplier($supplierProfileId, $methods, $details);
        } catch (\Throwable $exception) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }
            throw $exception;
        }
    }

    public function findOwned(int $userId, int|string $profileId): SupplierPaymentProfile
    {
        abort_unless(ctype_digit((string) $profileId), 404);
        $supplierProfileId = $this->profiles->supplierProfileId($userId);
        abort_unless($supplierProfileId, 404);

        return $this->profiles->findForSupplier($supplierProfileId, (int) $profileId) ?? abort(404);
    }

    private function formatProfile(?SupplierPaymentProfile $profile): array
    {
        $details = $profile?->details ?? [];
        $name = $details['payment_name'] ?? ($profile?->methods[0] ?? '');
        $accountHolder = $details['account_holder_name'] ?? '';
        $accountNumber = $details['account_number'] ?? '';
        $imagePath = $details['qr_file'] ?? null;

        // Read profiles created by the previous method-specific form until all
        // existing data has been normalized by the follow-up migration.
        if (!$accountHolder && isset($details['bank'])) {
            $accountHolder = $details['bank']['account_name'] ?? '';
            $accountNumber = $details['bank']['account_number'] ?? '';
        } elseif (!$accountHolder && isset($details['kpay'])) {
            $accountHolder = $details['kpay']['account_name'] ?? '';
            $accountNumber = $details['kpay']['phone'] ?? '';
            $imagePath = $details['kpay']['qr_file'] ?? $imagePath;
        } elseif (!$accountHolder && isset($details['wavepay'])) {
            $accountHolder = $details['wavepay']['account_name'] ?? '';
            $accountNumber = $details['wavepay']['phone'] ?? '';
            $imagePath = $details['wavepay']['qr_file'] ?? $imagePath;
        } elseif (!$accountHolder && isset($details['other'])) {
            $name = $details['other']['method_name'] ?? $name;
            $accountHolder = $details['other']['account_name'] ?? '';
            $accountNumber = $details['other']['account_id'] ?? '';
            $imagePath = $details['other']['qr_file'] ?? $imagePath;
        }

        return [
            'id' => $profile?->getKey(),
            'payment_name' => $name,
            'account_holder_name' => $accountHolder,
            'account_number' => $accountNumber,
            'image_path' => $imagePath,
            'image_url' => $imagePath ? Storage::disk('public')->url($imagePath) : null,
            'exists' => $profile !== null,
        ];
    }
}
