@extends('layouts.public')

@section('title', 'Hubungi Kami - Mini Katalog UMKM')

@section('content')

<style>
    .contact-container {
        max-width: 750px;
        margin: 20px auto;
    }

    .contact-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .contact-header h1 {
        color: #1f653e;
        font-size: 30px;
    }

    .contact-header p {
        color: #718078;
        line-height: 1.6;
    }

    .contact-card {
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.05);
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #dce4de;
        border-radius: 7px;
        font-size: 14px;
        font-family: Arial, sans-serif;
    }

    .form-group textarea {
        min-height: 140px;
        resize: vertical;
    }

    .submit-button {
        width: 100%;
        background: #1f653e;
        color: white;
        border: none;
        padding: 13px;
        border-radius: 7px;
        font-size: 15px;
        font-weight: bold;
        cursor: pointer;
    }

    .submit-button:hover {
        background: #174c30;
    }

    .success-message {
        background: #dff5e5;
        color: #216b3c;
        padding: 14px;
        border-radius: 7px;
        margin-bottom: 20px;
    }

    .error-message {
        color: #c0392b;
        font-size: 13px;
        margin-top: 5px;
    }
</style>

<div class="contact-container">

    <div class="contact-header">
        <h1>Hubungi Kami</h1>
        <p>
            Ada pertanyaan mengenai produk UMKM?
            Kirimkan pesan kepada kami melalui formulir berikut.
        </p>
    </div>

    <div class="contact-card">

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('public.contact.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                >
                @error('name')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="contoh@email.com"
                    required
                >
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="subject">Subjek</label>
                <input
                    type="text"
                    id="subject"
                    name="subject"
                    value="{{ old('subject') }}"
                    placeholder="Subjek pesan"
                    required
                >
                @error('subject')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="message">Isi Pesan</label>
                <textarea
                    id="message"
                    name="message"
                    placeholder="Tuliskan pesan kamu..."
                    required
                >{{ old('message') }}</textarea>
                @error('message')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="submit-button">
                Kirim Pesan
            </button>
        </form>

    </div>
</div>

@endsection