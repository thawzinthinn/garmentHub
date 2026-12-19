<?php

namespace App\Repositories;

use App\Contracts\ContactInquiryInterface;
use App\Models\ContactInquiry;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ContactInquiryRepository extends BaseRepository implements ContactInquiryInterface
{
    public function __construct()
    {
        parent::__construct('ContactInquiry');
    }

    public function getInboxPage(): LengthAwarePaginator
    {
        return ContactInquiry::query()
            ->latest()
            ->paginate(20);
    }

    public function notifySuperadmins(ContactInquiry $inquiry): void
    {
        $notificationTypeId = DB::table('master_data_items as items')
            ->join('master_data_categories as categories', 'categories.id', '=', 'items.master_data_category_id')
            ->where('categories.key', 'status')
            ->where('items.key', 'pending')
            ->value('items.id');

        if (! $notificationTypeId) {
            throw new RuntimeException('The notification status type is not configured.');
        }

        $superadminIds = User::query()
            ->with(['roles.permissions', 'permissions'])
            ->get()
            ->filter(fn (User $user): bool => $user->can('manage system permissions'))
            ->modelKeys();

        foreach ($superadminIds as $userId) {
            DB::table('notifications')->insert([
                'user_id' => $userId,
                'notification_type_id' => $notificationTypeId,
                'title' => 'New contact message',
                'message' => $inquiry->name . ' (' . $inquiry->email . ') sent a message through the landing page.',
                'related_type' => 'contact_inquiry',
                'related_id' => $inquiry->getKey(),
                'created_at' => now(),
            ]);
        }
    }
}
