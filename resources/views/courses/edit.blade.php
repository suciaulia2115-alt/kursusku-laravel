
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kursus | KursusKu</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar">
    <div class="container nav-inner">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark">K</span>
            <span>Kursus<span class="brand-gold">Ku</span></span>
        </a>

        <a href="{{ route('courses.index') }}" class="nav-button">
            Kembali ke Daftar Kursus
        </a>
    </div>
</nav>

<section class="course-management">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-kicker">KURSUSKU MANAGEMENT</span>
            <h1 class="mt-3" style="font-family: Georgia, serif; color: #49382e;">
                Edit Kursus
            </h1>
            <p style="color: #746357;">
                Perbarui informasi dan media pendukung kursus.
            </p>
        </div>

        <form action="{{ route('courses.update', $course->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="course-form">

            @csrf
            @method('PUT')

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="form-label">Kode Kursus</label>
                    <input type="text" name="code"
                        class="form-control @error('code') is-invalid @enderror"
                        value="{{ old('code', $course->code) }}">
                    @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nama Kursus</label>
                    <input type="text" name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $course->name) }}">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description"
                        class="form-control @error('description') is-invalid @enderror"
                        rows="4">{{ old('description', $course->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Biaya Kursus (Rp)</label>
                    <input type="number" name="fee"
                        class="form-control @error('fee') is-invalid @enderror"
                        value="{{ old('fee', $course->fee) }}" min="0">
                    @error('fee')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kuota Peserta</label>
                    <input type="number" name="quota"
                        class="form-control @error('quota') is-invalid @enderror"
                        value="{{ old('quota', $course->quota) }}"
                        min="1" max="500">
                    @error('quota')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="start_date"
                        class="form-control @error('start_date') is-invalid @enderror"
                        value="{{ old('start_date', $course->start_date->format('Y-m-d')) }}">
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status Kursus</label>
                    <select name="status"
                        class="form-select @error('status') is-invalid @enderror">
                        <option value="draft"
                            {{ old('status', $course->status) == 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>
                        <option value="open"
                            {{ old('status', $course->status) == 'open' ? 'selected' : '' }}>
                            Open
                        </option>
                        <option value="closed"
                            {{ old('status', $course->status) == 'closed' ? 'selected' : '' }}>
                            Closed
                        </option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <hr style="border-color: #d8c5b5;">
                    <h5 style="font-family: Georgia, serif; color: #49382e;">
                        Media Pendukung Kursus
                    </h5>
                    <p style="color: #88766a; font-size: 14px;">
                        Pilih file baru jika ingin mengganti media yang sudah tersimpan.
                        Kosongkan jika ingin mempertahankan media lama.
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Foto Cover Kursus</label>

                    @if($course->cover)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $course->cover) }}"
                                 alt="Cover {{ $course->name }}"
                                 style="width: 100%; max-width: 300px; height: 160px; object-fit: cover; border-radius: 12px;">
                        </div>
                    @else
                        <p class="text-muted small">Belum ada foto cover.</p>
                    @endif

                    <input type="file" name="cover"
                           accept=".jpg,.jpeg,.png,.webp"
                           class="form-control @error('cover') is-invalid @enderror">
                    <small class="text-muted">JPG, JPEG, PNG, WEBP. Maksimal 5 MB.</small>
                    @error('cover')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Ikon Kursus</label>

                    @if($course->icon)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $course->icon) }}"
                                 alt="Ikon {{ $course->name }}"
                                 style="width: 90px; height: 90px; object-fit: contain; border-radius: 12px; background: #f4eee8; padding: 8px;">
                        </div>
                    @else
                        <p class="text-muted small">Belum ada ikon kursus.</p>
                    @endif

                    <input type="file" name="icon"
                           accept=".jpg,.jpeg,.png,.webp"
                           class="form-control @error('icon') is-invalid @enderror">
                    <small class="text-muted">JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</small>
                    @error('icon')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Video Materi Kursus</label>

                    @if($course->video)
                        <div class="mb-3">
                            <video controls
                                   style="width: 100%; max-width: 500px; border-radius: 12px;">
                                <source src="{{ asset('storage/' . $course->video) }}">
                                Browser tidak mendukung pemutar video.
                            </video>
                        </div>
                    @else
                        <p class="text-muted small">Belum ada video materi.</p>
                    @endif

                    <input type="file" name="video"
                           accept=".mp4,.webm,.mov"
                           class="form-control @error('video') is-invalid @enderror">
                    <small class="text-muted">MP4, WEBM, MOV. Maksimal 50 MB.</small>
                    @error('video')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 d-flex flex-wrap gap-3 mt-4">
                    <button type="submit" class="course-button">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('courses.index') }}"
                       class="btn btn-outline-secondary rounded-3 px-4 py-3">
                        Batal
                    </a>
                </div>

            </div>
        </form>

    </div>
</section>

<footer class="footer">
    <div class="container footer-inner">
        <strong>KursusKu</strong>
        <p>© {{ date('Y') }} KursusKu. All Rights Reserved.</p>
    </div>
</footer>

</body>
</html>
