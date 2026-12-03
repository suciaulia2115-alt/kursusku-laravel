<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ParticipantController extends Controller
{
    /**
     * Menampilkan daftar seluruh peserta.
     */
    public function index()
    {
        $participants = Participant::with([
            'enrollments.course'
        ])
            ->latest()
            ->paginate(10);

        return view('participants.index', compact('participants'));
    }

    /**
     * Menampilkan formulir tambah peserta.
     */
    public function create()
    {
        return view('participants.create');
    }

    /**
     * Menyimpan peserta baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120', 'unique:participants,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'name.required' => 'Nama peserta wajib diisi.',
            'email.required' => 'Email peserta wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email peserta sudah terdaftar.',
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
            Participant::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'photo' => $photoPath,
            ]);
        } catch (Throwable $e) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $e;
        }

        return redirect()
            ->route('participants.index')
            ->with('success', 'Data peserta berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail peserta.
     */
    public function show(Participant $participant)
    {
        $participant->load('enrollments.course');

        return view('participants.show', compact('participant'));
    }

    /**
     * Menampilkan formulir edit peserta.
     */
    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    /**
     * Memperbarui data peserta.
     */
    public function update(Request $request, Participant $participant)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:120',
                Rule::unique('participants', 'email')
                    ->ignore($participant->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'name.required' => 'Nama peserta wajib diisi.',
            'email.required' => 'Email peserta wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan peserta lain.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $oldPhoto = $participant->photo;
        $newPhoto = null;

        if ($request->hasFile('photo')) {
            $newPhoto = $request->file('photo')
                ->store('participants', 'public');
        }

        try {
            $participant->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'photo' => $newPhoto ?: $oldPhoto,
            ]);
        } catch (Throwable $e) {
            if ($newPhoto) {
                Storage::disk('public')->delete($newPhoto);
            }

            throw $e;
        }

        // Hapus foto lama setelah foto baru berhasil disimpan.
        if ($newPhoto && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('participants.index')
            ->with('success', 'Data peserta berhasil diperbarui.');
    }

    /**
     * Menghapus peserta.
     * Hanya Admin yang boleh menghapus.
     */
    public function destroy(Participant $participant)
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403,
            'Maaf, hanya Admin yang boleh menghapus peserta.'
        );

        $photoPath = $participant->photo;

        $participant->delete();

        if ($photoPath) {
            Storage::disk('public')->delete($photoPath);
        }

        return redirect()
            ->route('participants.index')
            ->with('success', 'Data peserta berhasil dihapus.');
    }
}
