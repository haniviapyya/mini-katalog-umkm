<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Jobs\SendContactNotification;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $contact = Contact::create($validated);

        SendContactNotification::dispatch($contact->id);

        return redirect()
            ->route('public.contact')
            ->with('success', 'Pesan berhasil dikirim! Terima kasih telah menghubungi kami.');
    }
}