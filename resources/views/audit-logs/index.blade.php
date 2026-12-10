@extends('layouts.app')

@section('title', 'Audit Log - KursusKu')

@section('content')

<section class="audit-page">
    <div class="audit-container">

        <div class="audit-heading">
            <span class="audit-kicker">SYSTEM ACTIVITY</span>
            <h1>Audit Log Aktivitas</h1>
            <p>Riwayat aktivitas Admin dan Operator KursusKu.</p>
        </div>

        <div class="audit-card">

            <form method="GET"
                  action="{{ route('audit-logs.index') }}"
                  class="audit-filter">

                <select name="module">
                    <option value="">Semua Modul</option>
                    @foreach(['Course', 'Participant', 'Enrollment'] as $module)
                        <option value="{{ $module }}"
                            @selected(request('module') == $module)>
                            {{ $module }}
                        </option>
                    @endforeach
                </select>

                <select name="action">
                    <option value="">Semua Aktivitas</option>
                    @foreach(['CREATE', 'UPDATE', 'DELETE'] as $action)
                        <option value="{{ $action }}"
                            @selected(request('action') == $action)>
                            {{ $action }}
                        </option>
                    @endforeach
                </select>

                <input type="date"
                       name="date"
                       value="{{ request('date') }}">

                <button type="submit">Terapkan Filter</button>

                <a href="{{ route('audit-logs.index') }}">Reset</a>
            </form>

            <div class="audit-table-wrapper">

                <table class="audit-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>User</th>
                            <th>Role</th>
                            <th>Action</th>
                            <th>Module</th>
                            <th>Record ID</th>
                            <th>Description</th>
                            <th>Waktu</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td>{{ $logs->firstItem() + $loop->index }}</td>
                                <td>{{ $log->user_name }}</td>
                                <td>{{ $log->role }}</td>
                                <td>
                                    <span class="audit-badge {{ strtolower($log->action) }}">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td>{{ $log->module }}</td>
                                <td>{{ $log->record_id }}</td>
                                <td>{{ $log->description }}</td>
                                <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $log->ip_address ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="audit-empty">
                                    Belum ada aktivitas tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>

            <div class="audit-pagination">
                {{ $logs->links() }}
            </div>

        </div>
    </div>
</section>

@endsection
