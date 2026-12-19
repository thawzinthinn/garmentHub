<?php

namespace App\Services;

use App\Contracts\ContactInquiryInterface;
use App\Models\ContactInquiry;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ContactInquiries extends Common
{
    protected ContactInquiryInterface $contactInquiries;

    public function __construct(ContactInquiryInterface $contactInquiries)
    {
        parent::__construct($contactInquiries);
        $this->contactInquiries = $contactInquiries;
    }

    public function create(array $data): Model
    {
        return DB::transaction(function () use ($data): ContactInquiry {
            /** @var ContactInquiry $inquiry */
            $inquiry = $this->contactInquiries->create($data);
            $this->contactInquiries->notifySuperadmins($inquiry);

            return $inquiry;
        });
    }

    public function getInboxPageData(): array
    {
        return ['inquiries' => $this->contactInquiries->getInboxPage()];
    }
}
