<?php

namespace App\Contracts;

use App\Models\ContactInquiry;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ContactInquiryInterface extends BaseInterface
{
    public function getInboxPage(): LengthAwarePaginator;

    public function notifySuperadmins(ContactInquiry $inquiry): void;
}
