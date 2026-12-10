@extends('layouts.app')

@section('title', 'Dashboard KursusKu')

@section('content')
<style>
.dashboard-page {
    min-height: 100vh;
    background: #f7f2eb;
    padding: 38px 22px;
    color: #49372d;
}
.dashboard-container {
    max-width: 1250px;
    margin: auto;
}
.dashboard-header {
    background: linear-gradient(120deg, #35251e, #79583f);
    padding: 35px;
    border-radius: 19px;
    color: #fff8ef;
    margin-bottom: 27px;
    box-shadow: 0 12px 30px rgba(55,37,27,.15);
}
.dashboard-header .eyebrow {
    color: #e8c99d;
    letter-spacing: 3px;
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 12px;
}
.dashboard-header h1 {
    font-size: 30px;
    font-weight: 700;
    margin: 0 0 10px;
}
.dashboard-header p {
    color: #eadccc;
    margin: 0;
}
.dashboard-date {
    margin-top: 20px;
    color: #e8c99d;
    font-size: 13px;
}
.dashboard-stats {
    display: grid;
    grid-template-columns: repeat(4,1fr);
    gap: 18px;
    margin-bottom: 25px;
}
.stat-card {
    background: #fffdf9;
    border: 1px solid #e9ddcf;
    border-radius: 15px;
    padding: 23px;
    box-shadow: 0 6px 20px rgba(55,37,27,.05);
}
.stat-icon {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f1e6d8;
    color: #79583f;
    border-radius: 12px;
    font-size: 20px;
    margin-bottom: 17px;
}
.stat-label {
    color: #907b68;
    font-size: 13px;
    font-weight: 600;
}
.stat-number {
    color: #49372d;
    font-size: 30px;
    font-weight: 750;
    margin: 13px 0 5px;
}
.stat-note {
    color: #a28b74;
    font-size: 12px;
}
.dashboard-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 25px;
}
.dashboard-card {
    background: #fffdf9;
    border: 1px solid #e9ddcf;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 6px 20px rgba(55,37,27,.05);
    min-width: 0;
}
.dashboard-card h3 {
    color: #49372d;
    font-size: 17px;
    font-weight: 700;
    margin: 0 0 7px;
}
.dashboard-card p {
    color: #9a8775;
    font-size: 12px;
    margin-bottom: 22px;
}
.chart-area {
    height: 280px;
    position: relative;
}
.recent-table-wrap {
    overflow-x: auto;
}
.recent-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}
.recent-table th {
    background: #49372d;
    color: #fff8ef;
    padding: 14px;
    text-align: left;
    font-size: 12px;
}
.recent-table td {
    padding: 14px;
    border-bottom: 1px solid #eee5da;
    font-size: 13px;
}
.recent-table tr:hover td {
    background: #faf5ed;
}
.status-label {
    display: inline-block;
    padding: 5px 10px;
    background: #eee5da;
    color: #654a35;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}
.dashboard-footer {
    text-align: center;
    color: #a28b74;
    font-size: 12px;
    padding: 20px;
}
@media(max-width:950px) {
    .dashboard-stats {
        grid-template-columns: repeat(2,1fr);
    }
    .dashboard-grid {
        grid-template-columns: 1fr;
    }
}
@media(max-width:550px) {
    .dashboard-stats {
        grid-template-columns: 1fr;
    }
    .dashboard-header {
        padding: 25px;
    }
    .dashboard-header h1 {
        font-size: 24px;
    }
}
</style>

<div class="dashboard-page">
    <div class="dashboard-container">

        <div class="dashboard-header">
            <div class="eyebrow">KURSUSKU MANAGEMENT SYSTEM</div>
            <h1>Dashboard KursusKu</h1>
            <p>
                Selamat datang di pusat informasi dan pengelolaan
                data kursus KursusKu.
            </p>
            <div class="dashboard-date">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>

        <div class="dashboard-stats">
            <div class="stat-card">
                <div class="stat-icon">▤</div>
                <div class="stat-label">Total Kursus</div>
                <div class="stat-number">{{ number_format($totalCourses) }}</div>
                <div class="stat-note">Jumlah seluruh kursus</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">♙</div>
                <div class="stat-label">Total Peserta</div>
                <div class="stat-number">{{ number_format($totalParticipants) }}</div>
                <div class="stat-note">Jumlah seluruh peserta</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">▣</div>
                <div class="stat-label">Total Enrollment</div>
                <div class="stat-number">{{ number_format($totalEnrollments) }}</div>
                <div class="stat-note">Jumlah seluruh pendaftaran</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">◷</div>
                <div class="stat-label">Pendaftaran Bulan Ini</div>
                <div class="stat-number">{{ number_format($enrollmentsThisMonth) }}</div>
                <div class="stat-note">Pendaftaran bulan berjalan</div>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <h3>Enrollment per Course</h3>
                <p>Jumlah peserta yang mendaftar pada setiap kursus.</p>
                <div class="chart-area">
                    <canvas id="courseChart"></canvas>
                </div>
            </div>

            <div class="dashboard-card">
                <h3>Tren Enrollment</h3>
                <p>Perkembangan pendaftaran selama enam bulan terakhir.</p>
                <div class="chart-area">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>
        </div>

        <div class="dashboard-card">
            <h3>Pendaftaran Terbaru</h3>
            <p>Lima pendaftaran terakhir yang tercatat dalam sistem.</p>

            <div class="recent-table-wrap">
                <table class="recent-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Peserta</th>
                            <th>Nama Kursus</th>
                            <th>Status</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentEnrollments as $enrollment)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $enrollment->participant?->name ?? '-' }}</td>
                                <td>{{ $enrollment->course?->name ?? '-' }}</td>
                                <td>
                                    <span class="status-label">
                                        {{ ucfirst($enrollment->status ?? '-') }}
                                    </span>
                                </td>
                                <td>
                                    {{ $enrollment->created_at?->format('d-m-Y') ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center;padding:25px">
                                    Belum ada data pendaftaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="dashboard-footer">
            © {{ date('Y') }} KursusKu — Sistem Informasi Manajemen Kursus
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const courseLabels = @json($courseLabels);
const courseTotals = @json($courseTotals);
const trendLabels = @json($trendLabels);
const trendTotals = @json($trendTotals);

new Chart(document.getElementById('courseChart'), {
    type: 'bar',
    data: {
        labels: courseLabels,
        datasets: [{
            label: 'Jumlah Pendaftaran',
            data: courseTotals,
            backgroundColor: '#94704f',
            borderRadius: 7,
            maxBarThickness: 45
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { precision: 0 }
            }
        }
    }
});

new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: trendLabels,
        datasets: [{
            label: 'Jumlah Pendaftaran',
            data: trendTotals,
            borderColor: '#79583f',
            backgroundColor: 'rgba(121,88,63,.15)',
            fill: true,
            tension: .35,
            pointRadius: 4,
            pointBackgroundColor: '#79583f'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: { precision: 0 }
            }
        }
    }
});
</script>
@endsection
