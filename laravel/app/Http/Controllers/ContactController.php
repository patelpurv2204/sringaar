<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function submit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:120',
            'email'   => 'required|email|max:190',
            'phone'   => 'nullable|string|max:30',
            'message' => 'required|string|max:3000',
        ]);

        // TODO: send to email / store in DB when mail is configured
        // Mail::to(config('mail.from.address'))->send(new ContactMessage($validated));

        return back()->with('contact_ok', 'Message sent! We will reply within a day.');
    }
}
