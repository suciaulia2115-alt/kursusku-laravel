@extends('layouts.app')

@section('title', 'Pendaftaran Visitor - KursusKu')

@section('content')

<section class="visitor-page">
    <div class="visitor-wrapper">

        <div class="visitor-intro">
            <span class="visitor-kicker">THE ART OF LEARNING</span>

            <h1>
                Mulai Perjalanan
                <em>Belajarmu.</em>
            </h1>

            <p>
                Daftarkan dirimu dan temukan pengalaman belajar
                yang membuka peluang baru bersama KursusKu.
            </p>

            <div class="visitor-benefits">
                <div>✓ Pilihan kursus berkualitas</div>
                <div>✓ Pendaftaran mudah dan praktis</div>
                <div>✓ Data peserta tersimpan dengan aman</div>
            </div>
        </div>

        <div class="visitor-form-area">
            <span class="visitor-kicker">FORMULIR PENDAFTARAN</span>

            <h2>Daftar Sekarang</h2>

            <p class="visitor-subtitle">
                Lengkapi informasi berikut untuk bergabung.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger rounded-4 mb-4">
                    <strong>Periksa kembali data kamu:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('visitor.register.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <div class="mb-3">
                    <label for="course_id" class="form-label">
                        Pilih Kursus
                    </label>

                    <select
                        name="course_id"
                        id="course_id"
                        class="form-select"
                        required
                    >
                        <option value="">-- Pilih Kursus --</option>

                        @foreach ($courses as $course)
                            <option
                                value="{{ $course->id }}"
                                @selected(old('course_id') == $course->id)
                            >
                                {{ $course->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">
                        Alamat Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        maxlength="120"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">
                        Nomor Telepon
                        <span class="text-muted">(Opsional)</span>
                    </label>

                    <input
                        type="text"
                        name="phone"
                        id="phone"
                        class="form-control"
                        value="{{ old('phone') }}"
                        placeholder="Contoh: 081234567890"
                        maxlength="20"
                    >
                </div>

                <div class="mb-4">
                    <label for="photo" class="form-label">
                        Foto Peserta
                        <span class="text-muted">(Opsional)</span>
                    </label>

                    <input
                        type="file"
                        name="photo"
                        id="photo"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                    </small>
                </div>

                <button type="submit" class="visitor-submit">
                    Daftar Sekarang →
                </button>

                <p class="visitor-note">
                    Pastikan informasi yang kamu masukkan sudah benar.
                </p>
            </form>
        </div>
    </div>
</section>

<style>
.visitor-page {
    padding: 65px 20px;
    background: #f7f3ed;
}

.visitor-wrapper {
    max-width: 1120px;
    margin: auto;
    display: grid;
    grid-template-columns: 0.9fr 1.1fr;
    gap: 55px;
    align-items: center;
}

.visitor-intro {
    padding: 30px 10px;
}

.visitor-kicker {
    color: #a17b50;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 3px;
}

.visitor-intro h1 {
    color: #392719;
    font-family: Georgia, serif;
    font-size: clamp(38px, 5vw, 56px);
    line-height: 1.2;
    margin: 25px 0;
}

.visitor-intro h1 em {
    color: #a17b50;
}

.visitor-intro p {
    color: #796d61;
    line-height: 1.9;
    max-width: 420px;
}

.visitor-benefits {
    margin-top: 35px;
    display: grid;
    gap: 17px;
    color: #594533;
    font-size: 14px;
}

.visitor-form-area {
    background: #fffdfa;
    padding: 42px;
    border-radius: 22px;
    border: 1px solid #eadfce;
    box-shadow: 0 18px 55px rgba(65, 43, 25, 0.09);
}

.visitor-form-area h2 {
    color: #392719;
    font-family: Georgia, serif;
    font-size: 34px;
    margin-top: 12px;
}

.visitor-subtitle {
    color: #8a7b6b;
    margin-bottom: 28px;
}

.visitor-form-area .form-label {
    color: #594533;
    font-weight: 600;
    font-size: 13px;
}

.visitor-form-area .form-control,
.visitor-form-area .form-select {
    min-height: 48px;
    border-radius: 10px;
    border: 1px solid #e5d8c7;
    background-color: #fff;
    color: #493727;
}

.visitor-form-area .form-control:focus,
.visitor-form-area .form-select:focus {
    border-color: #a17b50;
    box-shadow: 0 0 0 3px rgba(161, 123, 80, 0.12);
}

.visitor-submit {
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 10px;
    color: #fffaf2;
    background: #493323;
    font-weight: 700;
    transition: 0.3s;
}

.visitor-submit:hover {
    background: #765436;
    transform: translateY(-2px);
}

.visitor-note {
    text-align: center;
    color: #978777;
    font-size: 12px;
    margin-top: 17px;
    margin-bottom: 0;
}

@media (max-width: 768px) {
    .visitor-wrapper {
        grid-template-columns: 1fr;
        gap: 25px;
    }

    .visitor-form-area {
        padding: 25px;
    }

    .visitor-page {
        padding: 35px 15px;
    }
}
</style>

@endsection
