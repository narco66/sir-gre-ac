<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('public.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120'],
            'organization' => ['nullable', 'string', 'max:160'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'consent' => ['accepted'],
        ]);

        $payload = [
            'submitted_at' => now()->toDateTimeString(),
            'ip' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'data' => $validated,
        ];

        Storage::append('contact/messages.jsonl', json_encode($payload));

        return back()->with('status', __('portal.contact.sent'));
    }
}
