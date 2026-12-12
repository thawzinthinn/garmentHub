<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('supplier_payment_profiles')->orderBy('id')->get()->each(function (object $profile): void {
            $methods = json_decode($profile->methods, true) ?: [];
            $details = json_decode($profile->details, true) ?: [];

            if (isset($details['payment_name'])) {
                return;
            }

            $accounts = [];
            foreach ($methods as $method) {
                $key = match ($method) {
                    'Bank Transfer' => 'bank',
                    'KBZPay' => 'kpay',
                    'WavePay' => 'wavepay',
                    'Other Mobile Wallet' => 'other',
                    default => null,
                };
                if (!$key) {
                    continue;
                }

                $legacy = $details[$key] ?? [];
                $name = $key === 'other'
                    ? ($legacy['method_name'] ?? $method)
                    : ($key === 'bank' && !empty($legacy['bank_name'])
                        ? $legacy['bank_name']
                        : $method);
                $accountHolder = $legacy['account_name'] ?? '';
                $accountNumber = match ($key) {
                    'bank' => $legacy['account_number'] ?? '',
                    'other' => $legacy['account_id'] ?? '',
                    default => $legacy['phone'] ?? '',
                };

                $accounts[] = [
                    'payment_name' => $name,
                    'account_holder_name' => $accountHolder,
                    'account_number' => $accountNumber,
                    'qr_file' => $legacy['qr_file'] ?? null,
                ];
            }

            if (!$accounts) {
                return;
            }

            $first = array_shift($accounts);
            DB::table('supplier_payment_profiles')->where('id', $profile->id)->update([
                'methods' => json_encode([$first['payment_name']]),
                'details' => json_encode($first),
            ]);

            foreach ($accounts as $account) {
                DB::table('supplier_payment_profiles')->insert([
                    'supplier_profile_id' => $profile->supplier_profile_id,
                    'methods' => json_encode([$account['payment_name']]),
                    'details' => json_encode($account),
                    'created_at' => $profile->created_at,
                    'updated_at' => $profile->updated_at,
                ]);
            }
        });
    }

    public function down(): void
    {
        // Account rows may have been added or edited after this migration.
    }
};
