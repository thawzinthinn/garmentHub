<?php

namespace App\Repositories;

use App\Contracts\SupplierManagementInterface;
use Illuminate\Support\Facades\DB;

class SupplierManagementRepository extends BaseRepository implements SupplierManagementInterface
{
    public function __construct()
    {
        parent::__construct('SupplierProfile');
    }

    public function allByRole(string $role)
    {
        abort_unless($role !== 'guest', 403);

        return $this->query()->latest()->paginate(15);
    }

    public function supplierManagementData(): array
    {
        $suppliers = DB::table('supplier_profiles as suppliers')
            ->join('users', 'users.id', '=', 'suppliers.user_id')
            ->leftJoin('master_data_items as statuses', 'statuses.id', '=', 'suppliers.supplier_status_id')
            ->leftJoin('supplier_material_listings as listings', 'listings.supplier_profile_id', '=', 'suppliers.id')
            ->select([
                'suppliers.id', 'suppliers.supplier_name', 'suppliers.supplier_code',
                'suppliers.description', 'users.email', 'users.phone',
                'statuses.value as status', 'suppliers.created_at',
            ])
            ->selectRaw('COUNT(listings.id) as listing_count')
            ->groupBy(
                'suppliers.id', 'suppliers.supplier_name', 'suppliers.supplier_code',
                'suppliers.description', 'users.email', 'users.phone',
                'statuses.value', 'suppliers.created_at'
            )
            ->latest('suppliers.created_at')
            ->limit(12)
            ->get();

        return [
            'metrics' => [
                ['label' => 'Supplier accounts', 'value' => DB::table('supplier_profiles')->count()],
                ['label' => 'Material listings', 'value' => DB::table('supplier_material_listings')->count()],
                [
                    'label' => 'Supplier accounts this month',
                    'value' => DB::table('supplier_profiles')
                        ->where('created_at', '>=', now()->startOfMonth())
                        ->count(),
                ],
            ],
            'columns' => ['Supplier', 'Code', 'Account email', 'Listings', 'Status', 'Joined'],
            'rows' => $suppliers->map(fn ($supplier) => [
                $supplier->supplier_name,
                $supplier->supplier_code,
                $supplier->email,
                $supplier->listing_count,
                $supplier->status ?: '—',
                $supplier->created_at,
                $supplier->phone,
                $supplier->description,
                $supplier->id,
            ]),
            'empty' => 'No supplier profiles have been created yet.',
        ];
    }
}
