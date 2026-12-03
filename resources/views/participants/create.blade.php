@extends('layouts.app')

@section('title', 'Tambah Peserta - KursusKu')

@section('content')

<div class="participant-form-page">
    <div class="participant-form-container">

        <div class="participant-form-heading">
            <span class="participant-kicker">MANAJEMEN PESERTA</span>
            <h1>Tambah Peserta</h1>
            <p>Masukkan informasi peserta baru ke dalam KursusKu.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data berikut:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="participant-form-card">

            <form action="{{ route('participants.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="participant-form-group">
                    <label for="name">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap peserta"
                        required>
                </div>

                <div class="participant-form-group">
                    <label for="email">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="contoh@email.com"
                        required>
                </div>

                <div class="participant-form-group">
                    <label for="phone">Nomor HP</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="Masukkan nomor HP">
                </div>

                <div class="participant-form-group">
                    <label for="photo">Foto Peserta</label>
                    <input
                        type="file"
                        id="photo"
                        name="photo"
                        accept=".jpg,.jpeg,.png,.webp">

                    <small>
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>
                </div>

                <div class="participant-form-actions">
                    <a href="{{ route('participants.index') }}"
                       class="participant-back-button">
                        Kembali
                    </a>

                    <button type="submit"
                            class="participant-submit-button">
                        Simpan Peserta
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<style>
.participant-form-page {
    background: #f7f3ed;
    min-height: 75vh;
    padding: 45px 20px;
}

.participant-form-container {
    max-width: 750px;
    margin: auto;
}

.participant-form-heading {
    margin-bottom: 25px;
}

.participant-kicker {
    color: #9b7955;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 2px;
}

.participant-form-heading h1 {
    color: #443326;
    font-size: 32px;
    font-weight: 700;
    margin: 10px 0;
}

.participant-form-heading p {
    color: #806e5d;
}

.participant-form-card {
    background: #fff;
    padding: 35px;
    border-radius: 18px;
    border: 1px solid #e9ddcf;
    box-shadow: 0 10px 30px rgba(76, 53, 34, .06);
}

.participant-form-group {
    margin-bottom: 22px;
}

.participant-form-group label {
    display: block;
    color: #4c392a;
    font-weight: 600;
    margin-bottom: 9px;
}

.participant-form-group input {
    display: block;
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #dfd1c1;
    border-radius: 9px;
    color: #453529;
    background: #fffdfa;
}

.participant-form-group input:focus {
    outline: none;
    border-color: #9b7955;
    box-shadow: 0 0 0 3px rgba(155, 121, 85, .12);
}

.participant-form-group small {
    display: block;
    color: #897966;
    margin-top: 8px;
}

.participant-form-actions {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    margin-top: 30px;
}

.participant-back-button,
.participant-submit-button {
    padding: 12px 22px;
    border-radius: 9px;
    text-decoration: none;
    font-weight: 600;
    border: none;
    cursor: pointer;
}

.participant-back-button {
    background: #eee6dc;
    color: #594633;
}

.participant-submit-button {
    background: #594332;
    color: #fff;
}

.participant-submit-button:hover {
    background: #76583d;
}

@media(max-width: 576px) {
    .participant-form-card {
        padding: 22px;
    }

    .participant-form-actions {
        flex-direction: column-reverse;
    }

    .participant-form-actions a,
    .participant-form-actions button {
        text-align: center;
        width: 100%;
    }
}
</style>

@endsection
