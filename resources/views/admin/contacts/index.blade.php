@extends('layouts.admin')

@section('title', 'Pesan Masuk - Mini Katalog UMKM')

@section('content')
<style>
    .contacts-page {
        max-width: 1200px;
        margin: auto;
    }

    .contacts-page h1 {
        margin-bottom: 8px;
    }

    .contacts-subtitle {
        color: #718078;
        margin-bottom: 25px;
    }

    .alert-success {
        background: #dff5e5;
        color: #216b3c;
        padding: 13px 18px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .contacts-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 10px;
        overflow: hidden;
    }

    .contacts-table th,
    .contacts-table td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #edf0ed;
    }

    .contacts-table th {
        background: #eaf3ed;
        color: #245c3b;
    }

    .status {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .unread {
        background: #fff0d2;
        color: #936000;
    }

    .read {
        background: #dff5e5;
        color: #216b3c;
    }

    .action-link {
        color: #1f653e;
        font-weight: bold;
        text-decoration: none;
    }

    .empty-message {
        text-align: center;
        padding: 35px;
        color: #718078;
        background: white;
    }

    .pagination {
        margin-top: 20px;
    }
</style>

<div class="contacts-page">
    <h1>Pesan Masuk</h1>
    <p class="contacts-subtitle">
        Daftar pesan dan pertanyaan dari pengunjung katalog UMKM.
    </p>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($contacts->count() > 0)
        <table class="contacts-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Subjek</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($contacts as $contact)
                    <tr>
                        <td>{{ $contact->name }}</td>
                        <td>{{ $contact->email }}</td>
                        <td>{{ $contact->subject }}</td>
                        <td>
                            @if($contact->is_read)
                                <span class="status read">Sudah Dibaca</span>
                            @else
                                <span class="status unread">Belum Dibaca</span>
                            @endif
                        </td>
                        <td>{{ $contact->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a class="action-link"
                               href="{{ route('admin.contacts.show', $contact) }}">
                                Detail
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination">
            {{ $contacts->links() }}
        </div>
    @else
        <div class="empty-message">
            Belum ada pesan masuk.
        </div>
    @endif
</div>
@endsection