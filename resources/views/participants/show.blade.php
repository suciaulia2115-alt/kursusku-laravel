@extends('layouts.app')

@section('title', 'Detail Peserta - KursusKu')

@section('content')

<section class="participant-page">
    <div class="participant-container">

        <div class="participant-heading">
            <div>
                <span class="participant-kicker">INFORMASI PESERTA</span>
                <h1>Detail Peserta</h1>
                <p>Informasi lengkap peserta KursusKu.</p>
            </div>

            <a href="{{ route('participants.index') }}" class="back-button">
                ← Kembali
            </a>
        </div>

        <div class="detail-card">

            <div class="detail-profile">
                @if ($participant->photo)
                    <img
                        src="{{ asset('storage/' . $participant->photo) }}"
                        alt="Foto {{ $participant->name }}"
                        class="detail-avatar"
                    >
                @else
                    <div class="detail-avatar detail-placeholder">
                        {{ strtoupper(substr($participant->name, 0, 1)) }}
                    </div>
                @endif

                <h2>{{ $participant->name }}</h2>
                <p>Peserta KursusKu</p>
            </div>

            <div class="detail-information">
                <div class="detail-item">
                    <span>Nama Lengkap</span>
                    <strong>{{ $participant->name }}</strong>
                </div>

                <div class="detail-item">
                    <span>Email</span>
                    <strong>{{ $participant->email }}</strong>
                </div>

                <div class="detail-item">
                    <span>Nomor Telepon</span>
                    <strong>{{ $participant->phone ?: '-' }}</strong>
                </div>
            </div>

            <div class="detail-courses">
                <h3>Kursus yang Diikuti</h3>

                @forelse ($participant->enrollments as $enrollment)
                    <div class="course-item">
                        <strong>
                            {{ $enrollment->course->name ?? 'Kursus tidak tersedia' }}
                        </strong>

                        <span>
                            {{ ucfirst($enrollment->status) }}
                        </span>
                    </div>
                @empty
                    <p>Peserta belum mengikuti kursus.</p>
                @endforelse
            </div>

        </div>
    </div>
</section>

<style>
.participant-page {
    min-height: 75vh;
    padding: 55px 20px;
    background: #f7f3ed;
}

.participant-container {
    max-width: 1000px;
    margin: auto;
}

.participant-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    gap: 20px;
}

.participant-kicker {
    color: #a17b50;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 3px;
}

.participant-heading h1 {
    color: #392719;
    font-family: Georgia, serif;
    font-size: 38px;
    margin: 12px 0;
}

.participant-heading p {
    color: #8a7b6b;
}

.back-button {
    display: inline-block;
    padding: 11px 18px;
    border-radius: 9px;
    background: #493323;
    color: white;
    text-decoration: none;
}

.back-button:hover {
    background: #765436;
    color: white;
}

.detail-card {
    background: #fffdfa;
    border: 1px solid #eadfce;
    border-radius: 20px;
    padding: 35px;
    box-shadow: 0 15px 40px rgba(65, 43, 25, 0.07);
}

.detail-profile {
    text-align: center;
    padding-bottom: 30px;
    border-bottom: 1px solid #eee5da;
}

.detail-avatar {
    width: 115px;
    height: 115px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #eadbc5;
}

.detail-placeholder {
    display: flex;
    justify-content: center;
    align-items: center;
    margin: auto;
    background: #eadbc5;
    color: #594533;
    font-size: 42px;
    font-weight: 700;
}

.detail-profile h2 {
    margin-top: 15px;
    color: #392719;
    font-family: Georgia, serif;
}

.detail-profile p {
    color: #8a7b6b;
}

.detail-information {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    padding: 30px 0;
}

.detail-item {
    background: #f7f3ed;
    padding: 18px;
    border-radius: 12px;
    overflow-wrap: anywhere;
}

.detail-item span {
    display: block;
    color: #927d68;
    font-size: 12px;
    margin-bottom: 8px;
}

.detail-item strong {
    color: #493323;
}

.detail-courses h3 {
    color: #392719;
    font-family: Georgia, serif;
    margin-bottom: 18px;
}

.course-item {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 15px;
    margin-bottom: 10px;
    background: #f7f3ed;
    border-radius: 10px;
    color: #594533;
}

.course-item span {
    color: #a17b50;
}

@media (max-width: 700px) {
    .detail-information {
        grid-template-columns: 1fr;
    }

    .detail-card {
        padding: 20px;
    }

    .participant-heading {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>

@endsection
