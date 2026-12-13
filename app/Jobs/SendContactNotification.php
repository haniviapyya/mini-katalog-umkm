<?php

namespace App\Jobs;

use App\Models\Contact;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendContactNotification implements ShouldQueue
{
    use Queueable;

    public $contactId;

    public function __construct(int $contactId)
    {
        $this->contactId = $contactId;
    }

    public function handle(): void
    {
        $contact = Contact::find($this->contactId);

        if (!$contact) {
            Log::warning('Pesan kontak tidak ditemukan.', [
                'contact_id' => $this->contactId,
            ]);

            return;
        }

        Log::info('Notifikasi pesan kontak berhasil diproses.', [
            'contact_id' => $contact->id,
            'name' => $contact->name,
            'email' => $contact->email,
            'subject' => $contact->subject,
        ]);
    }
}