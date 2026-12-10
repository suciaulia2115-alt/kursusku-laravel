
@extends('layouts.app')

@section('title', 'Data Peserta - KursusKu')

@section('content')

<section class="participant-page">
    <div class="participant-container">

        {{-- HEADER --}}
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

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- DAFTAR PESERTA --}}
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

                                {{-- NOMOR --}}
                                <td>
                                    {{ $participants->firstItem() + $loop->index }}
                                </td>

                                {{-- IDENTITAS PESERTA --}}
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

                                {{-- EMAIL --}}
                                <td>
                                    {{ $participant->email }}
                                </td>

                                {{-- TELEPON --}}
                                <td>
                                    {{ $participant->phone ?: '-' }}
                                </td>

                                {{-- KURSUS --}}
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

                                {{-- AKSI --}}
                                <td>
                                    <div class="participant-actions">

                                        {{-- DETAIL --}}
                                        <a
                                            href="{{ route('participants.show', $participant) }}"
                                            class="detail-button"
                                        >
                                            Detail
                                        </a>

                                        {{-- EDIT: ADMIN DAN OPERATOR --}}
                                        @if (auth()->check() && in_array(auth()->user()->role, ['admin', 'operator']))

                                            <a
                                                href="{{ route('participants.edit', $participant) }}"
                                                class="edit-button"
                                            >
                                                Edit
                                            </a>

                                        @endif

                                        {{-- HAPUS: KHUSUS ADMIN --}}
                                        @if (auth()->check() && auth()->user()->role === 'admin')

                                            <form
                                                action="{{ route('participants.destroy', $participant) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus peserta {{ addslashes($participant->name) }}? Data yang dihapus tidak dapat dikembalikan.')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="delete-button"
                                                >
                                                    Hapus
                                                </button>
                                            </form>

                                        @endif

                                    </div>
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

            {{-- PAGINATION --}}
            <div class="participant-pagination">
                {{ $participants->links() }}
            </div>

        </div>

    </div>
</section>

<style>

/* ================================
   HALAMAN PESERTA
================================ */

.participant-page {
    min-height: 75vh;
    padding: 55px 20px;
    background: #f7f3ed;
}

.participant-container {
    max-width: 1250px;
    margin: auto;
}

/* ================================
   HEADER
================================ */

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

/* ================================
   TOMBOL
================================ */

.back-button,
.detail-button {
    display: inline-block;
    text-decoration: none;
    padding: 11px 18px;
    border-radius: 9px;
    background: #493323;
    color: #fffaf2;
    font-weight: 600;
    border: none;
}

.back-button:hover,
.detail-button:hover {
    background: #765436;
    color: white;
}

/* TOMBOL EDIT */

.edit-button {
    display: inline-block;
    text-decoration: none;
    padding: 11px 18px;
    border-radius: 9px;
    background: #b18a58;
    color: #fffaf2;
    font-weight: 600;
    border: none;
    transition: 0.3s ease;
}

.edit-button:hover {
    background: #8e693d;
    color: white;
}

/* TOMBOL HAPUS */

.delete-button {
    display: inline-block;
    padding: 11px 18px;
    border: none;
    border-radius: 9px;
    background: #9b3d32;
    color: #fffaf2;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s ease;
}

.delete-button:hover {
    background: #762c25;
}

.participant-actions form {
    margin: 0;
}

/* ================================
   CARD PESERTA
================================ */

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

/* ================================
   TABEL
================================ */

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

/* ================================
   IDENTITAS DAN FOTO
================================ */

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

/* ================================
   TAG KURSUS
================================ */

.course-tag {
    display: inline-block;
    margin: 2px;
    padding: 6px 10px;
    border-radius: 7px;
    background: #f2e7d8;
    color: #765436;
    font-size: 12px;
}

/* ================================
   AKSI
================================ */

.participant-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

/* ================================
   DATA KOSONG
================================ */

.empty-data {
    text-align: center;
    padding: 35px !important;
    color: #8a7b6b;
}

/* ================================
   PAGINATION
================================ */

.participant-pagination {
    margin-top: 22px;
}

/* ================================
   RESPONSIVE
================================ */

@media (max-width: 768px) {

    .participant-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .participant-heading h1 {
        font-size: 30px;
    }

    .participant-card {
        padding: 17px;
    }

    .participant-card-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .participant-table {
        min-width: 850px;
    }

}

</style>

@endsection
