<?php

namespace App\Repositories;

use App\Contracts\RfqInterface;
use App\Models\Business;
use App\Models\Rfq;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RfqRepository extends BaseRepository implements RfqInterface
{
    public function __construct()
    {
        parent::__construct('Rfq');
    }

    public function businessOwnerRfqData(int $ownerUserId): array
    {
        $rfqs = Rfq::query()
            ->where('created_by', $ownerUserId)
            ->with($this->getEagerLoads())
            ->orderByDesc('request_date')
            ->orderByDesc('id')
            ->get();

        $ownerRfqs = $rfqs->map(function (Rfq $rfq): array {
            $firstItem = $rfq->lineItems->first();
            $recipientRows = $rfq->recipientRows;

            $quotes = $recipientRows
                ->filter(fn ($recipient) => $recipient->quotation !== null)
                ->map(function ($recipient): array {
                    $quotation = $recipient->quotation;
                    $supplier = $recipient->supplierProfile;
                    $profile = $supplier?->paymentProfile;
                    $details = $profile?->details ?: $quotation->payment_details ?: [];

                    foreach (['kpay', 'wavepay', 'other'] as $wallet) {
                        $path = $details[$wallet]['qr_file'] ?? null;
                        if ($path && !str_starts_with($path, 'http')) {
                            $details[$wallet]['qr_url'] = Storage::disk('public')->url($path);
                        }
                    }

                    $paidAmount = (float) $quotation->paymentTransactions
                        ->where('status', 'paid')
                        ->sum(fn ($payment) => (float) $payment->amount);
                    $pendingAmount = (float) $quotation->paymentTransactions
                        ->where('status', 'pending')
                        ->sum(fn ($payment) => (float) $payment->amount);
                    $totalAmount = (float) ($quotation->total_amount ?? 0);
                    $remainingAmount = max(0, $totalAmount - $paidAmount);
                    $paymentStatus = $totalAmount > 0 && $remainingAmount <= 0.009
                        ? 'Paid'
                        : ($paidAmount > 0
                            ? 'Partially Paid'
                            : ($pendingAmount > 0 ? 'Payment Under Review' : 'Unpaid'));

                    return [
                        'id' => $quotation->id,
                        'number' => $quotation->quotation_number,
                        'supplier' => $supplier?->supplier_name,
                        'total_amount' => $quotation->total_amount === null
                            ? null
                            : (float) $quotation->total_amount,
                        'paid_amount' => $paidAmount,
                        'pending_amount' => $pendingAmount,
                        'remaining_amount' => $remainingAmount,
                        'payment_status' => $paymentStatus,
                        'methods' => $profile?->methods ?: $quotation->payment_methods ?: [],
                        'details' => $details,
                        'status' => $paymentStatus,
                    ];
                })
                ->values();

            $status = $rfq->status?->value ?: 'Submitted';

            if ($quotes->isNotEmpty() && $quotes->every(fn (array $quote) => $quote['payment_status'] === 'Paid')) {
                $status = 'Paid';
            } elseif ($quotes->contains(fn (array $quote) => $quote['payment_status'] === 'Partially Paid')) {
                $status = 'Partially Paid';
            } elseif ($quotes->contains(fn (array $quote) => $quote['payment_status'] === 'Payment Under Review')) {
                $status = 'Payment Under Review';
            } elseif ($quotes->isNotEmpty() && $status !== 'Closed') {
                $status = 'Quotation Received';
            } elseif ($quotes->isEmpty() && stripos($status, 'closed') !== false) {
                $status = 'Closed';
            } elseif ($quotes->isEmpty()) {
                $status = 'Awaiting Quotations';
            }

            return [
                'id' => $rfq->id,
                'ref' => $rfq->rfq_number,
                'supplier' => $recipientRows
                    ->pluck('supplierProfile.supplier_name')
                    ->filter()
                    ->join(', ') ?: 'No supplier selected',
                'date' => $rfq->request_date?->format('Y-m-d'),
                'deadline' => $rfq->quotation_deadline?->format('Y-m-d') ?? $rfq->quotation_deadline,
                'total_amount' => $rfq->total_amount === null ? null : (float) $rfq->total_amount,
                'quotation_total_amount' => (float) $quotes->sum(fn (array $quote) => (float) ($quote['total_amount'] ?? 0)),
                'paid_amount' => (float) $quotes->sum('paid_amount'),
                'remaining_amount' => (float) $quotes->sum('remaining_amount'),
                'pending_amount' => (float) $quotes->sum('pending_amount'),
                'item' => $firstItem?->material?->material_name ?? 'Multiple materials',
                'category' => 'Materials',
                'quantity' => $firstItem ? (float) $firstItem->requested_quantity : 0,
                'unit' => $firstItem?->measurementUnit?->unit_symbol
                    ?: $firstItem?->measurementUnit?->unit_name
                    ?: '',
                'description' => $firstItem?->material?->description ?? '',
                'specifications' => $firstItem?->specifications ?? '',
                'delivery_date' => $rfq->required_date?->format('Y-m-d') ?? $rfq->required_date,
                'delivery_address' => $rfq->delivery_address,
                'payment_preference' => $this->paymentPreferenceLabel($rfq->payment_preference),
                'notes' => $rfq->notes,
                'quotation_count' => $quotes->count(),
                'quotations' => $quotes,
                'status' => $status,
            ];
        });

        return ['ownerRfqs' => $ownerRfqs->values()];
    }

    private function paymentPreferenceLabel(?string $preference): string
    {
        return match ($preference) {
            'payment_on_delivery' => 'Payment on Delivery',
            'full_advance' => 'Full Advance',
            'partial_advance' => '50% Advance, 50% on Delivery',
            'credit' => 'Credit',
            'custom' => 'Custom',
            default => $preference ?? '',
        };
    }

    public function forCurrentOwner(): Builder
    {
        $ownerUserId = Auth::id();
        abort_unless($ownerUserId, 401);

        return $this->query()
            ->where(function (Builder $query) use ($ownerUserId): void {
                $query->where('created_by', $ownerUserId)
                    ->orWhereHas('business', fn (Builder $businessQuery) => $businessQuery
                        ->where('owner_user_id', $ownerUserId));
            })
            ->with($this->getEagerLoads());
    }

    public function allByRole(string $role)
    {
        abort_unless($role !== 'guest', 403);

        return $this->forCurrentOwner()
            ->orderByDesc('request_date')
            ->paginate(10);
    }

    public function findById(int $id)
    {
        return $this->forCurrentOwner()->findOrFail($id);
    }

    public function create(array $data): Model
    {
        $businessId = $data['business_id'] ?? null;
        $this->assertBusinessOwnership($businessId === null ? null : (int) $businessId);

        return parent::create($data);
    }

    public function update(int $id, array $data): Model
    {
        $rfq = $this->findById($id);
        $businessId = array_key_exists('business_id', $data)
            ? ($data['business_id'] === null ? null : (int) $data['business_id'])
            : ($rfq->business_id === null ? null : (int) $rfq->business_id);
        $this->assertBusinessOwnership($businessId);
        $rfq->update($data);

        return $rfq;
    }

    public function delete(int $id): bool
    {
        return (bool) $this->findById($id)->delete();
    }

    private function assertBusinessOwnership(?int $businessId): void
    {
        if ($businessId === null) {
            return;
        }

        abort_unless(
            Business::query()
                ->whereKey($businessId)
                ->where('owner_user_id', Auth::id())
                ->exists(),
            403
        );
    }
}
