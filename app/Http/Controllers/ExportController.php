<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class ExportController extends Controller
{
    public function index(Request $request)
    {
        $filters = $this->validateFilters($request);
        $type = $filters['type'] ?? 'courses';

        $records = $this->buildQuery($type, $filters)->get();

        return view('reports.index', compact('records', 'type', 'filters'));
    }

    public function csv(Request $request)
    {
        $filters = $this->validateFilters($request);
        $type = $filters['type'] ?? 'courses';

        $records = $this->buildQuery($type, $filters)->get();

        $filename = 'laporan-' . $type . '-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($records, $type) {
            $output = fopen('php://output', 'w');

            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, $this->csvHeaders($type), ';');

            foreach ($records as $record) {
                fputcsv($output, $this->csvRow($record, $type), ';');
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function pdf(Request $request)
    {
        $filters = $this->validateFilters($request);
        $type = $filters['type'] ?? 'courses';

        $records = $this->buildQuery($type, $filters)->get();

        $pdf = Pdf::loadView('reports.pdf', [
            'records' => $records,
            'type' => $type,
            'filters' => $filters,
            'printedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download(
            'laporan-' . $type . '-' . now()->format('Ymd-His') . '.pdf'
        );
    }

    private function validateFilters(Request $request): array
    {
        return $request->validate([
            'type' => 'nullable|in:courses,participants,enrollments',
            'search' => 'nullable|string|max:150',
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
            'status' => 'nullable|string|max:30',
        ]);
    }

    private function buildQuery(string $type, array $filters): Builder
    {
        if ($type === 'participants') {
            $query = Participant::query();
        } elseif ($type === 'enrollments') {
            $query = Enrollment::with(['participant', 'course']);
        } else {
            $query = Course::query();
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($q) use ($type, $search) {
                if ($type === 'courses') {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                } elseif ($type === 'participants') {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                } else {
                    $q->whereHas('participant', function ($participant) use ($search) {
                        $participant->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })->orWhereHas('course', function ($course) use ($search) {
                        $course->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                    });
                }
            });
        }

        if (!empty($filters['status']) && in_array($type, ['courses', 'enrollments'])) {
            $query->where('status', $filters['status']);
        }

        $dateColumn = $type === 'courses' ? 'start_date' : 'created_at';

        if (!empty($filters['from'])) {
            $query->whereDate($dateColumn, '>=', $filters['from']);
        }

        if (!empty($filters['to'])) {
            $query->whereDate($dateColumn, '<=', $filters['to']);
        }

        return $query->latest();
    }

    private function csvHeaders(string $type): array
    {
        return match ($type) {
            'participants' => [
                'ID', 'Nama', 'Email', 'Telepon', 'Tanggal Dibuat'
            ],
            'enrollments' => [
                'ID', 'Nama Peserta', 'Kursus', 'Status', 'Tanggal Daftar'
            ],
            default => [
                'ID', 'Kode Kursus', 'Nama Kursus', 'Deskripsi',
                'Biaya', 'Kuota', 'Tanggal Mulai', 'Status'
            ],
        };
    }

    private function csvRow($record, string $type): array
    {
        return match ($type) {
            'participants' => [
                $record->id,
                $record->name,
                $record->email,
                $record->phone,
                $record->created_at?->format('d-m-Y H:i'),
            ],
            'enrollments' => [
                $record->id,
                $record->participant?->name ?? '-',
                $record->course?->name ?? '-',
                $record->status,
                $record->created_at?->format('d-m-Y H:i'),
            ],
            default => [
                $record->id,
                $record->code,
                $record->name,
                $record->description,
                $record->fee,
                $record->quota,
                $record->start_date?->format('d-m-Y'),
                $record->status,
            ],
        };
    }
}
