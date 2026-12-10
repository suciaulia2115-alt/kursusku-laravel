<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan KursusKu</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #49372d;
            font-size: 10px;
        }

        .header {
            background: #49372d;
            color: #fff8ee;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0 0 7px;
            font-size: 20px;
        }

        .header p {
            margin: 0;
            color: #eadcc9;
        }

        .info {
            margin-bottom: 15px;
            line-height: 1.8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #74513b;
            color: white;
            padding: 9px 7px;
            text-align: left;
        }

        td {
            border: 1px solid #e3d8ca;
            padding: 8px 7px;
        }

        tr:nth-child(even) {
            background: #f7f2eb;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
            color: #927e6a;
            font-size: 9px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>LAPORAN KURSUSKU</h2>
        <p>Laporan {{ ucfirst($type) }}</p>
    </div>

    <div class="info">
        <strong>Tanggal Cetak:</strong>
        {{ $printedAt->format('d-m-Y H:i') }}
        <br>
        <strong>Jumlah Data:</strong> {{ $records->count() }}
    </div>

    <table>
        <thead>
            @if($type === 'courses')
                <tr>
                    <th>ID</th>
                    <th>Kode</th>
                    <th>Nama Kursus</th>
                    <th>Biaya</th>
                    <th>Kuota</th>
                    <th>Tanggal Mulai</th>
                    <th>Status</th>
                </tr>
            @elseif($type === 'participants')
                <tr>
                    <th>ID</th>
                    <th>Nama Peserta</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Tanggal Dibuat</th>
                </tr>
            @else
                <tr>
                    <th>ID</th>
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
                        <td>{{ $record->id }}</td>
                        <td>{{ $record->code }}</td>
                        <td>{{ $record->name }}</td>
                        <td>Rp {{ number_format($record->fee, 0, ',', '.') }}</td>
                        <td>{{ $record->quota }}</td>
                        <td>{{ $record->start_date?->format('d-m-Y') ?? '-' }}</td>
                        <td>{{ ucfirst($record->status) }}</td>

                    @elseif($type === 'participants')
                        <td>{{ $record->id }}</td>
                        <td>{{ $record->name }}</td>
                        <td>{{ $record->email }}</td>
                        <td>{{ $record->phone ?? '-' }}</td>
                        <td>{{ $record->created_at?->format('d-m-Y') ?? '-' }}</td>

                    @else
                        <td>{{ $record->id }}</td>
                        <td>{{ $record->participant?->name ?? '-' }}</td>
                        <td>{{ $record->course?->name ?? '-' }}</td>
                        <td>{{ ucfirst($record->status ?? '-') }}</td>
                        <td>{{ $record->created_at?->format('d-m-Y') ?? '-' }}</td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="7">Tidak ada data yang ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak melalui Sistem Informasi KursusKu.
    </div>

</body>
</html>
