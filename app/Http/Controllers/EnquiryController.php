<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Http\Requests\EnquiryRequest;
use App\Models\Enquiry;
use App\Models\User;
use App\Notifications\NewEnquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

/** Saves what visitors send, then offers WhatsApp (FR-10 to FR-13). */
class EnquiryController extends Controller
{
    public function store(EnquiryRequest $request): RedirectResponse
    {
        $enquiry = Enquiry::create($request->enquiry());

        // The enquiry is already saved, so an email problem is logged and the visitor still gets the thank-you page.
        rescue(fn () => $this->emailStaff($enquiry));

        $request->session()->put('enquiry_id', $enquiry->id);

        return redirect()->route('enquiries.thanks');
    }

    public function thanks(Request $request): View|RedirectResponse
    {
        $enquiry = Enquiry::with(['company', 'service'])->find($request->session()->get('enquiry_id'));

        return $enquiry ? view('thanks', ['enquiry' => $enquiry]) : redirect()->route('contact');
    }

    /** Super admins get every enquiry; company managers get those for their own companies (FR-12). */
    private function emailStaff(Enquiry $enquiry): void
    {
        $staff = User::query()
            ->whereHas('roles', fn (Builder $query) => $query->where('name', Role::SuperAdmin->value))
            ->get()
            ->merge($enquiry->company->managers);

        Notification::locale('en')->send($staff, new NewEnquiry($enquiry));
    }
}
