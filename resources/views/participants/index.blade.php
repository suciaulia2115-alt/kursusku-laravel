@extends('layouts.app')

@section('title', 'Data Peserta - KursusKu')

@section('content')

<section class="participant-page">
    <div class="participant-container">

        <div class="participant-heading">
            <div>
                <span class="participant-kicker">MANAJEMEN PESERTA</span>
                <h1>Data Peserta</h1>
                <p>Kelola dan lihat informasi peserta yang telah mendaftar di KursusKu.</p>
            </div>

            <a href="{{ route('home') }}" class="back-button">
                ← Kembali
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="participant-card">

            <div class="participant-card-heading">
                <div>
                    <h2>Daftar Peserta</h2>
                    <p>Informasi peserta dan kursus yang diikuti</p>
                </div>

                <span class="participant-count">
                    {{ $participants->total() }} Peserta
                </span>
            </div>

            <div class="table-responsive">
                <table class="participant-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Peserta</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Kursus</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($participants as $participant)
                            <tr>

                                <td>
                                    {{ $participants->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="participant-identity">

                                        @if ($participant->photo)

                                            <img
                                                src="{{ asset('storage/' . $participant->photo) }}"
                                                alt="Foto {{ $participant->name }}"
                                                class="participant-avatar"
                                                loading="eager"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                            >

                                            <div
                                                class="participant-avatar participant-placeholder"
                                                style="display: none;"
                                            >
                                                {{ strtoupper(substr($participant->name, 0, 1)) }}
                                            </div>

                                        @else

                                            <div class="participant-avatar participant-placeholder">
                                                {{ strtoupper(substr($participant->name, 0, 1)) }}
                                            </div>

                                        @endif

                                        <strong>
                                            {{ $participant->name }}
                                        </strong>

                                    </div>
                                </td>

                                <td>
                                    {{ $participant->email }}
                                </td>

                                <td>
                                    {{ $participant->phone ?: '-' }}
                                </td>

                                <td>
                                    @forelse ($participant->enrollments as $enrollment)

                                        <span class="course-tag">
                                            {{ $enrollment->course->name ?? 'Kursus tidak tersedia' }}
                                        </span>

                                    @empty

                                        <span class="text-muted">
                                            Belum ada kursus
                                        </span>

                                    @endforelse
                                </td>

                                <td>
                                    <a
                                        href="{{ route('participants.show', $participant) }}"
                                        class="detail-button"
                                    >
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="empty-data">
                                    Belum ada peserta yang terdaftar.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="participant-pagination">
                {{ $participants->links() }}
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
    max-width: 1250px;
    margin: auto;
}

.participant-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 30px;
}

.participant-kicker {
    color: #a17b50;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 3px;
}

.participant-heading h1 {
    margin: 12px 0;
    color: #392719;
    font-family: Georgia, serif;
    font-size: 38px;
}

.participant-heading p,
.participant-card-heading p {
    color: #8a7b6b;
    margin-bottom: 0;
}

.back-button,
.detail-button {
    display: inline-block;
    text-decoration: none;
    padding: 11px 18px;
    border-radius: 9px;
    background: #493323;
    color: #fffaf2;
    font-weight: 600;
}

.back-button:hover,
.detail-button:hover {
    background: #765436;
    color: white;
}

.participant-card {
    background: #fffdfa;
    border: 1px solid #eadfce;
    border-radius: 18px;
    padding: 28px;
    box-shadow: 0 15px 40px rgba(65, 43, 25, 0.07);
}

.participant-card-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.participant-card-heading h2 {
    color: #392719;
    font-family: Georgia, serif;
    font-size: 25px;
}

.participant-count {
    padding: 9px 14px;
    border-radius: 20px;
    background: #f2e7d8;
    color: #765436;
    font-weight: 700;
    font-size: 13px;
}

.participant-table {
    width: 100%;
    border-collapse: collapse;
    color: #594533;
    font-size: 13px;
}

.participant-table th {
    padding: 15px 12px;
    text-align: left;
    background: #f5eee4;
    color: #594533;
    white-space: nowrap;
}

.participant-table td {
    padding: 15px 12px;
    border-bottom: 1px solid #eee5da;
    vertical-align: middle;
}

.participant-identity {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 160px;
}

.participant-avatar {
    display: block;
    flex-shrink: 0;
    width: 43px;
    height: 43px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #eadbc5;
}

.participant-placeholder {
    align-items: center;
    justify-content: center;
    background: #eadbc5;
    color: #594533;
    font-weight: 700;
    font-size: 18px;
}

.course-tag {
    display: inline-block;
    margin: 2px;
    padding: 6px 10px;
    border-radius: 7px;
    background: #f2e7d8;
    color: #765436;
    font-size: 12px;
}

.empty-data {
    text-align: center;
    padding: 35px !important;
    color: #8a7b6b;
}

.participant-pagination {
    margin-top: 22px;
}

@media (max-width: 768px) {
    .participant-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .participant-card {
        padding: 17px;
    }

    .participant-card-heading {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>

@endsection
