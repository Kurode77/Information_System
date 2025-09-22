@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Selamat Datang di CDC Polibatam</h1>
            <p class="lead mb-4">Career Development Center Politeknik Negeri Batam</p>
            <p class="mb-5">Temukan lowongan kerja terbaru, program magang, dan informasi karir untuk mahasiswa dan alumni</p>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <i class="fas fa-briefcase fa-3x mb-3"></i>
                            <h3>{{ $featuredJobs->count() }}+</h3>
                            <p>Lowongan Kerja Tersedia</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <i class="fas fa-user-graduate fa-3x mb-3"></i>
                            <h3>{{ $featuredInternships->count() }}+</h3>
                            <p>Program Magang & MBKM</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <i class="fas fa-newspaper fa-3x mb-3"></i>
                            <h3>{{ $latestNews->count() }}+</h3>
                            <p>Berita Terkini</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Jobs -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row mb-4">
                <div class="col">
                    <h2 class="text-center">Lowongan Kerja Terbaru</h2>
                    <p class="text-center text-muted">Temukan peluang karir yang sesuai dengan minat dan keahlian Anda</p>
                </div>
            </div>
            <div class="row g-4">
                @forelse($featuredJobs as $job)
                <div class="col-md-4">
                    <div class="card h-100 card-hover">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <img src="{{ $job->getCompanyLogoUrl() }}" alt="{{ $job->company_name }}" 
                                     class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                <span class="badge bg-{{ $job->type === 'job' ? 'primary' : 'success' }}">
                                    {{ $job->type === 'job' ? 'Kerja' : 'Magang' }}
                                </span>
                            </div>
                            <h5 class="card-title">{{ $job->title }}</h5>
                            <h6 class="card-subtitle mb-2 text-muted">{{ $job->company_name }}</h6>
                            <p class="card-text">
                                <i class="fas fa-map-marker-alt me-2"></i>{{ $job->location }}<br>
                                <i class="fas fa-clock me-2"></i>{{ $job->employment_type }}<br>
                                <i class="fas fa-calendar me-2"></i>Tutup: {{ $job->formatted_deadline }}
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="{{ route('career-opportunity.show', $job->id) }}" class="btn btn-primary btn-sm">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>Belum ada lowongan kerja tersedia saat ini.
                    </div>
                </div>
                @endforelse
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('career-opportunities') }}" class="btn btn-outline-primary">
                    Lihat Semua Lowongan <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Featured Internships -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col">
                    <h2 class="text-center">Program Magang & MBKM</h2>
                    <p class="text-center text-muted">Tingkatkan pengalaman dan skill melalui program magang berkualitas</p>
                </div>
            </div>
            <div class="row g-4">
                @forelse($featuredInternships as $internship)
                <div class="col-md-4">
                    <div class="card h-100 card-hover">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <img src="{{ $internship->getCompanyLogoUrl() }}" alt="{{ $internship->company_name }}" 
                                     class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                <span class="badge bg-{{ $internship->type === 'internship' ? 'warning' : 'info' }}">
                                    {{ $internship->type === 'internship' ? 'Magang' : 'MBKM' }}
                                </span>
                            </div>
                            <h5 class="card-title">{{ $internship->title }}</h5>
                            <h6 class="card-subtitle mb-2 text-muted">{{ $internship->company_name }}</h6>
                            <p class="card-text">
                                <i class="fas fa-map-marker-alt me-2"></i>{{ $internship->location }}<br>
                                <i class="fas fa-calendar me-2"></i>{{ $internship->duration }}<br>
                                <i class="fas fa-clock me-2"></i>Pendaftaran: {{ $internship->formatted_registration_deadline }}
                            </p>
                            @if($internship->quota)
                            <div class="progress mb-2">
                                <div class="progress-bar" style="width: {{ min(100, ($internship->registration_count / $internship->quota) * 100) }}%">
                                    {{ $internship->registration_count }}/{{ $internship->quota }}
                                </div>
                            </div>
                            @endif
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="{{ route('internship-program.show', $internship->id) }}" class="btn btn-warning btn-sm">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>Belum ada program magang tersedia saat ini.
                    </div>
                </div>
                @endforelse
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('internship-programs') }}" class="btn btn-outline-warning">
                    Lihat Semua Program <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Latest News -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row mb-4">
                <div class="col">
                    <h2 class="text-center">Berita Terkini</h2>
                    <p class="text-center text-muted">Informasi terbaru seputar karir, lowongan, dan kegiatan CDC</p>
                </div>
            </div>
            <div class="row g-4">
                @forelse($latestNews as $news)
                <div class="col-md-4">
                    <div class="card h-100 card-hover">
                        <img src="{{ $news->featured_image_url }}" class="card-img-top" alt="{{ $news->title }}" 
                             style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <span class="badge bg-secondary mb-2">{{ $news->formatted_published_at }}</span>
                            <h5 class="card-title">{{ $news->title }}</h5>
                            <p class="card-text">{{ $news->excerpt_or_content }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>{{ $news->read_time }} min baca
                                </small>
                                <small class="text-muted">
                                    <i class="fas fa-eye me-1"></i>{{ $news->view_count }} views
                                </small>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="{{ route('news.show', $news->slug) }}" class="btn btn-outline-secondary btn-sm">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>Belum ada berita tersedia saat ini.
                    </div>
                </div>
                @endforelse
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('news') }}" class="btn btn-outline-secondary">
                    Lihat Semua Berita <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>
@endsection