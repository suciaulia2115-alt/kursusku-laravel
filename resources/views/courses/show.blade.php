
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kursus | KursusKu</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark: #38271f;
            --mocha: #594438;
            --medium: #80634f;
            --gold: #c69b61;
            --gold-light: #ead4ae;
            --cream: #f7f3ed;
            --ivory: #fffdf9;
            --text: #49382e;
            --muted: #8a796c;
            --border: #eadfd1;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--cream);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        /* NAVBAR */
        .navbar {
            background: var(--dark);
            box-shadow: 0 7px 25px rgba(56,39,31,.12);
        }

        .nav-inner {
            min-height: 82px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: white;
            font-size: 23px;
            font-weight: 700;
            text-decoration: none;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border: 1px solid var(--gold);
            border-radius: 12px;
            color: var(--gold-light);
            font-family: 'Playfair Display', serif;
            font-size: 24px;
        }

        .brand-gold {
            color: var(--gold-light);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .nav-links a {
            color: #f8eade;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--gold-light);
        }

        .nav-add {
            padding: 11px 17px;
            border-radius: 9px;
            background: linear-gradient(135deg, #f1d9ad, #c69b61);
            color: var(--dark) !important;
            font-weight: 700 !important;
        }

        /* MAIN */
        .detail-section {
            min-height: 85vh;
            padding: 35px 0 75px;
            background:
                radial-gradient(circle at top right, #ead9c5 0, transparent 32%),
                linear-gradient(135deg, #fbf7f0, #f0e5d7);
        }

        .detail-container {
            width: min(1150px, 92%);
            margin: auto;
        }

        .breadcrumb-custom {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
            color: var(--muted);
            font-size: 13px;
        }

        .breadcrumb-custom a {
            color: var(--medium);
            text-decoration: none;
            font-weight: 600;
        }

        /* HERO COURSE */
        .course-hero {
            display: grid;
            grid-template-columns: 1.2fr .9fr;
            min-height: 285px;
            overflow: hidden;
            margin-bottom: 18px;
            background: var(--ivory);
            border: 1px solid var(--border);
            border-radius: 22px;
            box-shadow: 0 15px 40px rgba(79,55,38,.08);
        }

        .hero-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 35px;
        }

        .course-identity {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 17px;
        }

        .course-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 15px;
            background: #f8f1e8;
        }

        .course-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 5px;
        }

        .icon-fallback {
            color: var(--medium);
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
        }

        .course-status {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-open {
            background: #e5f1e7;
            color: #3c7650;
        }

        .status-draft {
            background: #f8edd9;
            color: #9b7132;
        }

        .status-closed {
            background: #f6e3e1;
            color: #a74c45;
        }

        .course-code {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 11px;
            letter-spacing: 1px;
        }

        .hero-content h1 {
            margin: 0 0 10px;
            color: var(--dark);
            font-family: 'Playfair Display', serif;
            font-size: clamp(27px, 4vw, 38px);
            font-weight: 700;
        }

        .hero-description {
            margin: 0 0 22px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .btn-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 15px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s;
        }

        .btn-back {
            border: 1px solid #d8c8b7;
            background: white;
            color: var(--mocha);
        }

        .btn-edit {
            border: 1px solid var(--mocha);
            background: var(--mocha);
            color: white;
        }

        .btn-delete {
            border: 1px solid #d98e88;
            background: white;
            color: #a74c45;
        }

        .btn-custom:hover {
            transform: translateY(-2px);
        }

        .hero-image {
            min-height: 285px;
            overflow: hidden;
            background: linear-gradient(135deg, #e8d8c4, #c8ad8d);
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            min-height: 285px;
            display: block;
            object-fit: cover;
        }

        .hero-placeholder {
            height: 100%;
            min-height: 285px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 12px;
            color: #745b45;
            text-align: center;
        }

        .hero-placeholder span {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            font-weight: 700;
        }

        .hero-placeholder small {
            font-size: 12px;
        }

        /* BOTTOM LAYOUT */
        .content-layout {
            display: grid;
            grid-template-columns: 1.45fr .85fr;
            gap: 18px;
            align-items: start;
        }

        .content-card {
            padding: 27px;
            background: var(--ivory);
            border: 1px solid var(--border);
            border-radius: 19px;
            box-shadow: 0 12px 32px rgba(79,55,38,.06);
        }

        .section-kicker {
            display: block;
            margin-bottom: 9px;
            color: #a27a48;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.8px;
        }

        .section-title {
            margin: 0 0 17px;
            color: var(--dark);
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 700;
        }

        .summary-description {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.9;
            white-space: pre-line;
        }

        .feature-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 20px 0 25px;
        }

        .feature-pill {
            padding: 8px 12px;
            border: 1px solid #eee3d6;
            border-radius: 30px;
            background: #fbf7f1;
            color: var(--mocha);
            font-size: 11px;
            font-weight: 600;
        }

        .feature-pill::before {
            content: "• ";
            color: var(--gold);
        }

        /* VIDEO */
        .media-heading {
            margin: 25px 0 13px;
            padding-top: 23px;
            border-top: 1px solid var(--border);
            color: var(--dark);
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            font-weight: 700;
        }

        .media-video {
            width: 100%;
            max-height: 380px;
            display: block;
            background: #211812;
            border-radius: 13px;
        }

        .media-empty {
            padding: 22px;
            border: 1px dashed #d8c8b7;
            border-radius: 13px;
            background: #fbf7f1;
            color: var(--muted);
            text-align: center;
            font-size: 13px;
        }

        /* COURSE INFORMATION */
        .info-card {
            position: sticky;
            top: 20px;
        }

        .info-card .section-title {
            font-family: 'DM Sans', sans-serif;
            font-size: 17px;
        }

        .info-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 0;
            border-bottom: 1px solid #f0e8df;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-icon {
            width: 37px;
            height: 37px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: #f4eee6;
            color: var(--medium);
            font-size: 15px;
        }

        .info-text {
            min-width: 0;
            flex: 1;
        }

        .info-label {
            display: block;
            margin-bottom: 4px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .info-value {
            display: block;
            color: var(--dark);
            font-size: 13px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .fee-value {
            color: #a4773d;
            font-size: 16px;
        }

        /* FOOTER */
        .footer {
            padding: 25px 0;
            background: var(--dark);
            color: #f8eade;
        }

        .footer-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .footer strong {
            color: var(--gold-light);
            font-size: 20px;
        }

        .footer p {
            margin: 0;
            color: #d8c7b8;
            font-size: 12px;
        }

        @media (max-width: 850px) {
            .nav-links {
                gap: 12px;
            }

            .course-hero {
                grid-template-columns: 1fr 1fr;
            }

            .content-layout {
                grid-template-columns: 1fr;
            }

            .info-card {
                position: static;
            }
        }

        @media (max-width: 600px) {
            .nav-inner {
                padding: 14px 0;
            }

            .nav-links {
                justify-content: center;
                flex-wrap: wrap;
                margin-top: 12px;
            }

            .course-hero {
                grid-template-columns: 1fr;
            }

            .hero-content {
                padding: 25px 21px;
            }

            .hero-image,
            .hero-image img {
                min-height: 210px;
                max-height: 260px;
            }

            .content-card {
                padding: 22px 18px;
            }

            .footer-inner {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container nav-inner d-flex justify-content-between align-items-center flex-wrap">

        <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark">K</span>
            <span>Kursus<span class="brand-gold">Ku</span></span>
        </a>

        <div class="nav-links">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('courses.index') }}" class="active">Course</a>
            <a href="{{ route('courses.create') }}" class="nav-add">+ Tambah Course</a>
        </div>

    </div>
</nav>

<section class="detail-section">
    <div class="detail-container">

        <div class="breadcrumb-custom">
            <a href="{{ route('home') }}">Beranda</a>
            <span>/</span>
            <a href="{{ route('courses.index') }}">Course</a>
            <span>/</span>
            <span>{{ $course->name }}</span>
        </div>

        <!-- BAGIAN ATAS -->
        <div class="course-hero">

            <div class="hero-content">

                <div class="course-identity">

                    <div class="course-icon">
                        @if($course->icon)
                            <img src="{{ asset('storage/' . $course->icon) }}"
                                 alt="Ikon {{ $course->name }}">
                        @else
                            <span class="icon-fallback">K</span>
                        @endif
                    </div>

                    <div>
                        <span class="course-status status-{{ $course->status }}">
                            {{ ucfirst($course->status) }}
                        </span>

                        <span class="course-code">
                            {{ $course->code }}
                        </span>
                    </div>

                </div>

                <h1>{{ $course->name }}</h1>

                <p class="hero-description">
                    {{ $course->description ?: 'Informasi dan materi pembelajaran kursus tersedia di halaman ini.' }}
                </p>

                <div class="hero-actions">

                    <a href="{{ route('courses.index') }}" class="btn-custom btn-back">
                        ← Kembali ke Katalog
                    </a>

                    <a href="{{ route('courses.edit', $course->id) }}" class="btn-custom btn-edit">
                        Edit Course
                    </a>

                    @if(auth()->check() && auth()->user()->role === 'admin')
                        <form action="{{ route('courses.destroy', $course->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus kursus ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-custom btn-delete">
                                Delete
                            </button>
                        </form>
                    @endif

                </div>
            </div>

            <div class="hero-image">

                @if($course->cover)
                    <img src="{{ asset('storage/' . $course->cover) }}"
                         alt="Cover {{ $course->name }}">
                @else
                    <div class="hero-placeholder">
                        <span>KursusKu</span>
                        <small>Cover kursus belum tersedia</small>
                    </div>
                @endif

            </div>

        </div>

        <!-- BAGIAN BAWAH -->
        <div class="content-layout">

            <!-- RINGKASAN -->
            <div class="content-card">

                <span class="section-kicker">● RINGKASAN COURSE</span>

                <h2 class="section-title">Informasi Pembelajaran</h2>

                <div class="summary-description">
                    {{ $course->description ?: 'Belum ada deskripsi pembelajaran untuk kursus ini.' }}
                </div>

                <div class="feature-list">
                    <span class="feature-pill">Materi Terstruktur</span>
                    <span class="feature-pill">Praktik Langsung</span>
                    <span class="feature-pill">Berbasis Proyek</span>
                </div>

                <h3 class="media-heading">Video Materi Pembelajaran</h3>

                @if($course->video)
                    <video controls preload="metadata" class="media-video">
                        <source src="{{ asset('storage/' . $course->video) }}">
                        Browser kamu tidak mendukung pemutar video.
                    </video>
                @else
                    <div class="media-empty">
                        Video materi kursus belum tersedia.
                    </div>
                @endif

            </div>

            <!-- INFORMASI COURSE -->
            <aside class="content-card info-card">

                <span class="section-kicker">● INFORMASI COURSE</span>

                <h2 class="section-title">Detail Course</h2>

                <div class="info-row">
                    <div class="info-icon">▣</div>
                    <div class="info-text">
                        <span class="info-label">Biaya</span>
                        <span class="info-value fee-value">
                            Rp {{ number_format($course->fee, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon">♙</div>
                    <div class="info-text">
                        <span class="info-label">Kuota</span>
                        <span class="info-value">
                            {{ $course->quota }} Peserta
                        </span>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon">▦</div>
                    <div class="info-text">
                        <span class="info-label">Mulai</span>
                        <span class="info-value">
                            {{ $course->start_date ? $course->start_date->format('d M Y') : '-' }}
                        </span>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon">☑</div>
                    <div class="info-text">
                        <span class="info-label">Status Kursus</span>
                        <span class="info-value">
                            {{ ucfirst($course->status) }}
                        </span>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon">⌕</div>
                    <div class="info-text">
                        <span class="info-label">Kode Kursus</span>
                        <span class="info-value">
                            {{ $course->code }}
                        </span>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon">♧</div>
                    <div class="info-text">
                        <span class="info-label">Nama Kursus</span>
                        <span class="info-value">
                            {{ $course->name }}
                        </span>
                    </div>
                </div>

            </aside>

        </div>

    </div>
</section>

<footer class="footer">
    <div class="container footer-inner">
        <strong>KursusKu</strong>
        <p>© {{ date('Y') }} KursusKu. All Rights Reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
