@extends('layouts.app')

@section('title', 'Laporan KursusKu')

@section('content')
<style>
    .report-page {
        background: #f7f2eb;
        min-height: 100vh;
        padding: 45px 20px;
        color: #49372d;
    }

    .report-container {
        max-width: 1200px;
        margin: auto;
    }

    .report-heading {
        background: linear-gradient(135deg, #38271f, #74513b);
        color: #fff8ee;
        padding: 32px;
        border-radius: 18px;
        margin-bottom: 25px;
        box-shadow: 0 12px 30px rgba(62, 42, 29, .15);
    }

    .report-heading h1 {
        font-size: 28px;
        font-weight: 700;
        margin: 0 0 8px;
    }

    .report-heading p {
        margin: 0;
        color: #e7d5bf;
    }

    .report-card {
        background: #fffdf9;
        border: 1px solid #e8ddce;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 22px;
        box-shadow: 0 7px 22px rgba(62, 42, 29, .06);
    }

    .report-card h3 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 20px;
        color: #49372d;
    }

    .report-form {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 17px;
    }

    .report-field label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .report-field input,
    .report-field select {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #ddcfbd;
        border-radius: 9px;
        background: #fff;
        color: #49372d;
        outline: none;
    }

    .report-field input:focus,
    .report-field select:focus {
        border-color: #a77b50;
        box-shadow: 0 0 0 3px rgba(167, 123, 80, .12);
    }

    .report-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 20px;
    }

    .report-btn {
        display: inline-block;
        padding: 11px 19px;
        border-radius: 9px;
        text-decoration: none;
        border: none;
        font-weight: 600;
        cursor: pointer;
        font-size: 13px;
    }

    .btn-search {
        background: #49372d;
        color: white;
    }

    .btn-reset {
        background: #eee5da;
        color: #49372d;
    }

    .btn-csv {
        background: #58734d;
        color: white;
    }

    .btn-pdf {
        background: #a64e43;
        color: white;
    }

    .report-btn:hover {
        opacity: .85;
        color: white;
    }

    .report-table-wrap {
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .report-table th {
        background: #49372d;
        color: #fff8ee;
        padding: 14px;
        text-align: left;
        font-size: 13px;
    }

    .report-table td {
        padding: 13px 14px;
        border-bottom: 1px solid #eee5da;
        font-size: 13px;
    }

    .report-table tr:hover td {
        background: #faf5ed;
    }

    .report-count {
        color: #84674f;
        font-size: 13px;
        margin-bottom: 15px;
    }

    .report-empty {
        text-align: center;
        padding: 35px;
        color: #927e6a;
    }

    @media(max-width: 750px) {
        .report-form {
            grid-template-columns: 1fr;
        }

        .report-heading h1 {
            font-size: 23px;
        }
    }
</style>

<div class="report-page">
    <div class="report-container">

        <div class="report-heading">
            <h1>Laporan KursusKu</h1>
            <p>Kelola, filter, dan unduh laporan data sistem KursusKu.</p>
        </div>

        <div class="report-card">
            <h3>Filter Laporan</h3>

            <form action="{{ route('reports.index') }}" method="GET">
                <div class="report-form">

                    <div class="report-field">
                        <label>Jenis Laporan</label>
                        <select name="type" id="reportType">
                            <option value="courses" {{ $type === 'courses' ? 'selected' : '' }}>
                                Data Kursus
                            </option>
                            <option value="participants" {{ $type === 'participants' ? 'selected' : '' }}>
                                Data Peserta
                            </option>
                            <option value="enrollments" {{ $type === 'enrollments' ? 'selected' : '' }}>
                                Data Pendaftaran
                            </option>
                        </select>
                    </div>

                    <div class="report-field">
                        <label>Pencarian</label>
                        <input
                            type="text"
                            name="search"
                            value="{{ $filters['search'] ?? '' }}"
                            placeholder="Cari nama, kode, atau email..."
                        >
                    </div>

                    <div class="report-field">
                        <label>Status</label>
                        <select name="status" id="reportStatus">
                            <option value="">Semua Status</option>
                            <option value="open" {{ ($filters['status'] ?? '') === 'open' ? 'selected' : '' }}>Open</option>
                            <option value="draft" {{ ($filters['status'] ?? '') === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="closed" {{ ($filters['status'] ?? '') === 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>

                    <div class="report-field">
                        <label>Tanggal Dari</label>
                        <input type="date" name="from" value="{{ $filters['from'] ?? '' }}">
                    </div>

                    <div class="report-field">
                        <label>Tanggal Sampai</label>
                        <input type="date" name="to" value="{{ $filters['to'] ?? '' }}">
                    </div>

                </div>

                <div class="report-actions">
                    <button type="submit" class="report-btn btn-search">
                        Terapkan Filter
                    </button>

                    <a href="{{ route('reports.index') }}" class="report-btn btn-reset">
                        Reset
                    </a>
                </div>
            </form>

            <div class="report-actions">
                <a href="{{ route('reports.csv', request()->query()) }}"
                   class="report-btn btn-csv">
                    ↓ Export CSV
                </a>

                <a href="{{ route('reports.pdf', request()->query()) }}"
                   class="report-btn btn-pdf">
                    ↓ Export PDF
                </a>
            </div>
        </div>

        <div class="report-card">
            <h3>Hasil Laporan</h3>

            <div class="report-count">
                Total data ditemukan: <strong>{{ $records->count() }}</strong>
            </div>

            <div class="report-table-wrap">
                <table class="report-table">
                    <thead>
                        @if($type === 'courses')
                            <tr>
                                <th>No.</th>
                                <th>Kode</th>
                                <th>Nama Kursus</th>
                                <th>Biaya</th>
                                <th>Kuota</th>
                                <th>Tanggal Mulai</th>
                                <th>Status</th>
                            </tr>
                        @elseif($type === 'participants')
                            <tr>
                                <th>No.</th>
                                <th>Nama Peserta</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Tanggal Dibuat</th>
                            </tr>
                        @else
                            <tr>
                                <th>No.</th>
                                <th>Nama Peserta</th>
                                <th>Kursus</th>
                                <th>Status</th>
                                <th>Tanggal Daftar</th>
                            </tr>
                        @endif
                    </thead>

                    <tbody>
                        @forelse($records as $record)
                            <tr>
                                @if($type === 'courses')
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $record->code }}</td>
                                    <td>{{ $record->name }}</td>
                                    <td>Rp {{ number_format($record->fee, 0, ',', '.') }}</td>
                                    <td>{{ $record->quota }}</td>
                                    <td>{{ $record->start_date?->format('d-m-Y') ?? '-' }}</td>
                                    <td>{{ ucfirst($record->status) }}</td>

                                @elseif($type === 'participants')
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $record->name }}</td>
                                    <td>{{ $record->email }}</td>
                                    <td>{{ $record->phone ?? '-' }}</td>
                                    <td>{{ $record->created_at?->format('d-m-Y') ?? '-' }}</td>

                                @else
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $record->participant?->name ?? '-' }}</td>
                                    <td>{{ $record->course?->name ?? '-' }}</td>
                                    <td>{{ ucfirst($record->status ?? '-') }}</td>
                                    <td>{{ $record->created_at?->format('d-m-Y') ?? '-' }}</td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="report-empty">
                                    Tidak ada data yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script>
    const reportType = document.getElementById('reportType');
    const reportStatus = document.getElementById('reportStatus');

    function updateStatusFilter() {
        const isParticipant = reportType.value === 'participants';
        reportStatus.disabled = isParticipant;

        if (isParticipant) {
            reportStatus.value = '';
        }
    }

    reportType.addEventListener('change', updateStatusFilter);
    updateStatusFilter();
</script>
@endsection
