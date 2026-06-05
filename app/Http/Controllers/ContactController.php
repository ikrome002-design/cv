<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    /**
     * Persist a contact submission.
     *
     * Email delivery is intentionally out of MVP scope. When ready, dispatch
     * a Mailable here (e.g. Mail::to(...)->queue(new ContactMessageReceived(...)))
     * and keep the DB row as the authoritative record.
     */
    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        ContactMessage::create([
            ...$request->validated(),
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);

        return back(303)->with('contact_status', 'sent');
    }
}
