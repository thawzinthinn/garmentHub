<?php

namespace App\Services;

use App\Repositories\SupplierPaymentProfileRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class SupplierPaymentProfileService
{
    public function __construct(private readonly SupplierPaymentProfileRepository $profiles)
    {
    }

    public function save(int $userId, array $data, array $qrFiles): array
    {
        $supplierId = $this->profiles->supplierProfileId($userId);
        abort_unless($supplierId, 403, 'Supplier profile not found.');

        $details = $data['details'];
        $newPaths = [];
        foreach (['kpay', 'wavepay', 'other'] as $method) {
            $file = $qrFiles[$method] ?? null;
            if ($file instanceof UploadedFile) {
                $path = $file->store("supplier-payment-qr/{$supplierId}", 'public');
                $newPaths[] = $path;
                $details[$method]['qr_file'] = $path;
            }
        }

        try {
            $this->profiles->save($supplierId, $data['methods'], $details);
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($newPaths);
            throw $exception;
        }

        return ['methods' => $data['methods'], 'details' => $details];
    }
}
