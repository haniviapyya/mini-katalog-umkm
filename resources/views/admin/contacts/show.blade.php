@extends('layouts.admin')

@section('title', 'Detail Pesan - Mini Katalog UMKM')

@section('content')
<style>
    .detail-page {
        max-width: 850px;
        margin: auto;
    }

    .detail-page h1 {
        margin-bottom: 8px;
    }

    .detail-subtitle {
        color: #718078;
        margin-bottom: 25px;
    }

    .message-card {
        background: white;
        padding: 28px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .message-field {
        margin-bottom: 22px;
    }

    .message-field label {
        display: block;
        font-weight: bold;
        color: #1f653e;
        margin-bottom: 7px;
    }

    .message-field p {
        margin: 0;
        color: #35443a;
        line-height: 1.7;
    }

    .message-content {
        white-space: pre-wrap;
        background: #f5f7f6;
        padding: 18px;
        border-radius: 8px;
    }

    .detail-actions {
        display: flex;
        gap: 12px;
        margin-top: 25px;
        align-items: center;
    }

    .back-button {
        background: #e8eee9;
        color: #245c3b;
        padding: 10px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
    }

    .delete-button {
        background: #c0392b;
        color: white;
        padding: 10px 18px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
    }
</style>

<div class="detail-page">
    <h1>Detail Pesan</h1>
    <p class="detail-subtitle">
        Informasi lengkap pesan dari pengunjung.
    </p>

    <div class="message-card">
        <div class="message-field">
            <label>Nama Pengirim</label>
            <p>{{ $contact->name }}</p>
        </div>

        <div class="message-field">
            <label>Email</label>
            <p>{{ $contact->email }}</p>
        </div>

        <div class="message-field">
            <label>Subjek</label>
            <p>{{ $contact->subject }}</p>
        </div>

        <div class="message-field">
            <label>Tanggal Pesan</label>
            <p>{{ $contact->created_at->format('d/m/Y H:i') }}</p>
        </div>

        <div class="message-field">
            <label>Isi Pesan</label>
            <p class="message-content">{{ $contact->message }}</p>
        </div>

        <div class="detail-actions">
            <a href="{{ route('admin.contacts.index') }}" class="back-button">
                Kembali
            </a>

            <form action="{{ route('admin.contacts.destroy', $contact) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                @csrf
                @method('DELETE')

                <button type="submit" class="delete-button">
                    Hapus Pesan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection