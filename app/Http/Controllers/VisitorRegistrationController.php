<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RuntimeException;

class VisitorRegistrationController extends Controller
{
    // Menampilkan formulir pendaftaran Visitor
    public function create()
    {
        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('visitor.register', compact('courses'));
    }

    // Memproses pendaftaran Visitor
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => [
                'required',
                Rule::exists('courses', 'id')
                    ->where('status', 'open'),
            ],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'course_id.required' => 'Silakan pilih kursus.',
            'course_id.exists' => 'Kursus tidak tersedia atau sudah ditutup.',
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')
                ->store('participants', 'public');
        }

        try {
            $oldPhoto = DB::transaction(function () use (
                $validated,
                $photoPath
            ) {
                $participant = Participant::firstOrCreate(
                    ['email' => $validated['email']],
                    [
                        'name' => $validated['name'],
                        'phone' => $validated['phone'] ?? null,
                        'photo' => $photoPath,
                    ]
                );

                $alreadyRegistered = Enrollment::where(
                    'participant_id',
                    $participant->id
                )->where(
                    'course_id',
                    $validated['course_id']
                )->exists();

                if ($alreadyRegistered) {
                    throw new RuntimeException(
                        'Kamu sudah terdaftar pada kursus tersebut.'
                    );
                }

                $previousPhoto = $participant->photo;

                $participant->update([
                    'name' => $validated['name'],
                    'phone' => $validated['phone'] ?? $participant->phone,
                    'photo' => $photoPath ?: $participant->photo,
                ]);

                Enrollment::create([
                    'participant_id' => $participant->id,
                    'course_id' => $validated['course_id'],
                    'status' => 'registered',
                ]);

                return $previousPhoto;
            });

            // Hapus foto lama setelah transaksi berhasil.
            if ($photoPath && $oldPhoto && $oldPhoto !== $photoPath) {
                Storage::disk('public')->delete($oldPhoto);
            }

        } catch (RuntimeException $e) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            return back()
                ->withInput()
                ->withErrors(['course_id' => $e->getMessage()]);

        } catch (\Throwable $e) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $e;
        }

        return redirect()
            ->route('visitor.register')
            ->with('success', 'Pendaftaran berhasil! Selamat bergabung di KursusKu.');
    }
}
