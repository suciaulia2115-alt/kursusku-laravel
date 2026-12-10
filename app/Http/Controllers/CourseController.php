<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));

        $allowedStatuses = ['open', 'closed', 'draft'];

        $courses = Course::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($status, $allowedStatuses, true),
                function ($query) use ($status) {
                    $query->where('status', $status);
                }
            )
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('courses.index', compact('courses', 'search', 'status'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(StoreCourseRequest $request)
    {
        $data = $request->validated();

        foreach (['cover', 'icon', 'video'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)
                    ->store('courses/' . $field, 'public');
            } else {
                unset($data[$field]);
            }
        }

        Course::create($data);

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil ditambahkan.');
    }

    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        $data = $request->validated();
        $oldFiles = [];

        foreach (['cover', 'icon', 'video'] as $field) {
            if ($request->hasFile($field)) {
                $oldFiles[$field] = $course->{$field};

                $data[$field] = $request->file($field)
                    ->store('courses/' . $field, 'public');
            } else {
                unset($data[$field]);
            }
        }

        $course->update($data);

        // Hapus file lama setelah file baru berhasil disimpan.
        foreach ($oldFiles as $oldFile) {
            if ($oldFile) {
                Storage::disk('public')->delete($oldFile);
            }
        }

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    public function destroy(Course $course)
    {
        // Hanya Admin yang boleh menghapus kursus.
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403,
            'Maaf, hanya Admin yang boleh menghapus kursus.'
        );

        $files = [
            $course->cover,
            $course->icon,
            $course->video,
        ];

        $course->delete();

        foreach ($files as $file) {
            if ($file) {
                Storage::disk('public')->delete($file);
            }
        }

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }
}
