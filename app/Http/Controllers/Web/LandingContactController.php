<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ContactInquiries;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingContactController extends Controller
{
    public function __construct(ContactInquiries $contactInquiries)
    {
        parent::__construct($contactInquiries);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->getValidatedData($request);
        $data['user_id'] = $request->user()?->getKey();
        $this->createResource($data);

        return redirect()->to(route('home') . '#contact')
            ->with('contact_message_sent', __('Thanks for contacting us. Your message has been sent.'));
    }

    public function index(): View
    {
        return view('platform_admin.contact_messages.index', $this->service->getInboxPageData());
    }
}
