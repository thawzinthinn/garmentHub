<?php

namespace App\Repositories;

use App\Contracts\RfqInterface;
use App\Models\Business;
use App\Models\Rfq;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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

        $supplierIds = $rfqs->flatMap(fn (Rfq $rfq) => $rfq->recipientRows->pluck('supplier_profile_id'))
            ->filter()->unique()->values();
        $materialIds = $rfqs->flatMap(fn (Rfq $rfq) => $rfq->lineItems->pluck('material_catalog_id'))
            ->filter()->unique()->values();
        $colorsBySupplierMaterial = DB::table('supplier_material_listings as listings')
            ->join('supplier_material_listing_colors as listing_colors', 'listing_colors.supplier_material_listing_id', '=', 'listings.id')
            ->join('colors', 'colors.id', '=', 'listing_colors.color_id')
            ->whereIn('listings.supplier_profile_id', $supplierIds)
            ->whereIn('listings.material_catalog_id', $materialIds)
            ->get([
                'listings.supplier_profile_id',
                'listings.material_catalog_id',
                'colors.id',
                'colors.color_name',
                'colors.color_code',
            ])
            ->groupBy(fn ($color): string => $color->supplier_profile_id . ':' . $color->material_catalog_id)
            ->map(fn ($colors) => $colors->map(fn ($color): array => [
                'id' => (int) $color->id,
                'name' => $color->color_name,
                'code' => $color->color_code,
            ])->values()->all());

        $quotationTotalsByItem = DB::table('quotation_items as quotation_items')
            ->join('quotations', 'quotations.id', '=', 'quotation_items.quotation_id')
            ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
            ->whereIn('recipients.rfq_id', $rfqs->pluck('id'))
            ->select('recipients.rfq_id', 'quotation_items.rfq_item_id')
            ->selectRaw('SUM(quotation_items.total_amount) as quoted_total')
            ->groupBy('recipients.rfq_id', 'quotation_items.rfq_item_id')
            ->get()
            ->keyBy(fn ($row): string => $row->rfq_id . ':' . $row->rfq_item_id);

        $ownerRfqs = $rfqs->map(function (Rfq $rfq) use ($colorsBySupplierMaterial, $quotationTotalsByItem): array {
            $firstItem = $rfq->lineItems->first();
            $recipientRows = $rfq->recipientRows;
            $items = $rfq->lineItems->map(function ($lineItem) use ($rfq, $recipientRows, $colorsBySupplierMaterial, $quotationTotalsByItem): array {
                $colors = $recipientRows
                    ->flatMap(fn ($recipient) => $colorsBySupplierMaterial->get(
                        ($recipient->supplier_profile_id ?? 0) . ':' . $lineItem->material_catalog_id,
                        []
                    ))
                    ->unique('id')
                    ->values()
                    ->all();
                $quotedTotal = $quotationTotalsByItem->get($rfq->id . ':' . $lineItem->id)?->quoted_total;

                return [
                    'id' => (int) $lineItem->id,
                    'name' => $lineItem->material?->material_name ?? 'Material',
                    'category' => 'Materials',
                    'quantity' => (float) $lineItem->requested_quantity,
                    'unit' => $lineItem->measurementUnit?->unit_symbol ?: $lineItem->measurementUnit?->unit_name ?: '',
                    'amount' => $quotedTotal !== null
                        ? (float) $quotedTotal
                        : ($lineItem->unit_price !== null
                            ? (float) $lineItem->unit_price * (float) $lineItem->requested_quantity
                            : null),
                    'colors' => $colors,
                ];
            })->values()->all();

            $quotes = $recipientRows
                ->filter(fn ($recipient) => $recipient->quotation !== null)
                ->map(function ($recipient) use ($rfq, $colorsBySupplierMaterial): array {
                    $quotation = $recipient->quotation;
                    $supplier = $recipient->supplierProfile;
                    $supplierColors = $rfq->lineItems
                        ->flatMap(fn ($item) => $colorsBySupplierMaterial->get(
                            ($supplier?->id ?? 0) . ':' . $item->material_catalog_id,
                            []
                        ))
                        ->unique('id')
                        ->values();
                    $profile = $supplier?->paymentProfile;
                    $methods = $quotation->payment_methods ?: ($profile?->methods ?: []);
                    $details = $quotation->payment_details ?: ($profile?->details ?: []);
                    $paymentOptions = [];

                    foreach ($details as $key => $account) {
                        if (!is_array($account)) {
                            continue;
                        }

                        if (isset($account['payment_name'])) {
                            $imagePath = $account['qr_file'] ?? null;
                            $paymentOptions[] = [
                                'id' => $account['payment_profile_id'] ?? $key,
                                'payment_name' => $account['payment_name'],
                                'account_holder_name' => $account['account_holder_name'] ?? '',
                                'account_number' => $account['account_number'] ?? '',
                                'image_url' => $imagePath
                                    ? (str_starts_with($imagePath, 'http') ? $imagePath : Storage::disk('public')->url($imagePath))
                                    : null,
                            ];
                        }
                    }

                    // Keep displaying account details saved by quotations made
                    // before payment accounts became individually selectable.
                    if (!$paymentOptions) {
                        $legacyPayments = [
                            'bank' => $details['bank'] ?? $details['Bank Transfer'] ?? null,
                            'kpay' => $details['kpay'] ?? $details['KBZPay'] ?? null,
                            'wavepay' => $details['wavepay'] ?? $details['WavePay'] ?? null,
                            'other' => $details['other'] ?? $details['Other Mobile Wallet'] ?? null,
                        ];
                        foreach ($legacyPayments as $key => $account) {
                            if (!is_array($account)) {
                                continue;
                            }

                            $imagePath = $account['qr_file'] ?? null;
                            $paymentOptions[] = [
                                'id' => $key,
                                'payment_name' => $key === 'bank'
                                    ? ($account['bank_name'] ?? 'Bank Transfer')
                                    : ($account['method_name'] ?? ['kpay' => 'KBZPay', 'wavepay' => 'WavePay', 'other' => 'Other Wallet'][$key]),
                                'account_holder_name' => $account['account_name'] ?? '',
                                'account_number' => $account['account_number'] ?? $account['phone'] ?? $account['account_id'] ?? '',
                                'image_url' => $imagePath
                                    ? (str_starts_with($imagePath, 'http') ? $imagePath : Storage::disk('public')->url($imagePath))
                                    : null,
                            ];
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
                        'colors' => $supplierColors,
                        'total_amount' => $quotation->total_amount === null
                            ? null
                            : (float) $quotation->total_amount,
                        'paid_amount' => $paidAmount,
                        'pending_amount' => $pendingAmount,
                        'remaining_amount' => $remainingAmount,
                        'payment_status' => $paymentStatus,
                        'methods' => $methods,
                        'details' => $details,
                        'payment_options' => $paymentOptions,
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
                'items' => $items,
                'colors' => $firstItem && $recipientRows->isNotEmpty()
                    ? $colorsBySupplierMaterial->get(
                        $recipientRows->first()->supplier_profile_id . ':' . $firstItem->material_catalog_id,
                        []
                    )
                    : [],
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
