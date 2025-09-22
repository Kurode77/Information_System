@extends('layouts.app')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('internship-programs') }}">Program Magang</a></li>
            <li class="breadcrumb-item active">{{ $internshipProgram->title }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h2 class="mb-0">{{ $internshipProgram->title }}</h2>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h4>{{ $internshipProgram->company_name }}</h4>
                            <div class="d-flex flex-wrap gap-2 mb-2">
                                <span class="badge bg-{{ $internshipProgram->type === 'internship' ? 'warning' : 'info' }}">
                                    {{ $internshipProgram->type === 'internship' ? 'Program Magang' : 'Program MBKM' }}
                                </span>
                                <span class="badge bg-secondary">{{ $internshipProgram->work_type }}</span>
                                <span class="badge bg-success">{{ $internshipProgram->duration }}</span>
                                <span class="badge bg-primary">{{ $internshipProgram->location }}</span>
                                @if($internshipProgram->is_featured)
                                <span class="badge bg-danger">Featured</span>
                                @endif
                            </div>
                        </div>
                        <img src="{{ $internshipProgram->getCompanyLogoUrl() }}" alt="{{ $internshipProgram->company_name }}" 
                             class="rounded" style="width: 100px; height: 100px; object-fit: cover;">
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p><strong><i class="fas fa-calendar me-2"></i>Batas Pendaftaran:</strong> {{ $internshipProgram->formatted_registration_deadline }}</p>
                            <p><strong><i class="fas fa-clock me-2"></i>Durasi:</strong> {{ $internshipProgram->duration }}</p>
                            <p><strong><i class="fas fa-map-marker-alt me-2"></i>Lokasi:</strong> {{ $internshipProgram->location }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong><i class="fas fa-users me-2"></i>Kuota:</strong> 
                                @if($internshipProgram->has_quota)
                                    {{ $internshipProgram->current_registrations }}/{{ $internshipProgram->quota }}
                                @else
                                    Tidak Terbatas
                                @endif
                            </p>
                            <p><strong><i class="fas fa-eye me-2"></i>Dilihat:</strong> {{ $internshipProgram->view_count }} kali</p>
                            <p><strong><i class="fas fa-user-check me-2"></i>Pendaftar:</strong> {{ $internshipProgram->registration_count }} orang</p>
                        </div>
                    </div>

                    @if($internshipProgram->is_expired)
                    <div class="alert alert-danger mb-4">
                        <i class="fas fa-exclamation-triangle me-2"></i>Pendaftaran program ini sudah ditutup.
                    </div>
                    @elseif($internshipProgram->is_quota_full)
                    <div class="alert alert-warning mb-4">
                        <i class="fas fa-info-circle me-2"></i>Kuota program ini sudah penuh.
                    </div>
                    @else
                    <div class="alert alert-success mb-4">
                        <i class="fas fa-check-circle me-2"></i>Pendaftaran masih terbuka hingga {{ $internshipProgram->formatted_registration_deadline }}
                    </div>
                    @endif

                    <div class="mb-4">
                        <h4>Deskripsi Program</h4>
                        <div class="content">{!! $internshipProgram->description !!}</div>
                    </div>

                    @if($internshipProgram->learning_objectives && count($internshipProgram->learning_objectives) > 0)
                    <div class="mb-4">
                        <h4>Tujuan Pembelajaran</h4>
                        <ul>
                            @foreach($internshipProgram->learning_objectives as $objective)
                            <li>{{ $objective }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if($internshipProgram->requirements && count($internshipProgram->requirements) > 0)
                    <div class="mb-4">
                        <h4>Persyaratan</h4>
                        <ul>
                            @foreach($internshipProgram->requirements as $requirement)
                            <li>{{ $requirement }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if($internshipProgram->benefits && count($internshipProgram->benefits) > 0)
                    <div class="mb-4">
                        <h4>Benefit & Fasilitas</h4>
                        <ul>
                            @foreach($internshipProgram->benefits as $benefit)
                            <li>{{ $benefit }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if($internshipProgram->stipend)
                    <div class="alert alert-info">
                        <h5><i class="fas fa-money-bill-wave me-2"></i>Stipend</h5>
                        <p class="mb-0">{{ $internshipProgram->stipend }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Company Info -->
            <div class="card mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Informasi Perusahaan</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <img src="{{ $internshipProgram->getCompanyLogoUrl() }}" alt="{{ $internshipProgram->company_name }}" 
                             class="img-fluid rounded" style="max-height: 100px;">
                    </div>
                    <h6>{{ $internshipProgram->company_name }}</h6>
                    @if($internshipProgram->company_email)
                    <p><i class="fas fa-envelope me-2"></i>{{ $internshipProgram->company_email }}</p>
                    @endif
                    @if($internshipProgram->company_phone)
                    <p><i class="fas fa-phone me-2"></i>{{ $internshipProgram->company_phone }}</p>
                    @endif
                    @if($internshipProgram->company_website)
                    <p><i class="fas fa-globe me-2"></i>
                        <a href="{{ $internshipProgram->company_website }}" target="_blank">Website Perusahaan</a>
                    </p>
                    @endif
                </div>
            </div>

            <!-- Registration Info -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Informasi Pendaftaran</h5>
                </div>
                <div class="card-body">
                    @if($internshipProgram->is_expired)
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>Pendaftaran sudah ditutup.
                    </div>
                    @elseif($internshipProgram->is_quota_full)
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle me-2"></i>Kuota sudah penuh.
                    </div>
                    @else
                    <p><strong>Status:</strong> <span class="badge bg-success">Buka</span></p>
                    <p><strong>Batas Pendaftaran:</strong> {{ $internshipProgram->formatted_registration_deadline }}</p>
                    
                    @if($internshipProgram->is_external_registration)
                    <p>Untuk mendaftar program ini, silakan kunjungi link berikut:</p>
                    <a href="{{ $internshipProgram->external_link }}" class="btn btn-warning w-100" target="_blank">
                        <i class="fas fa-external-link-alt me-2"></i>Daftar Sekarang
                    </a>
                    @else
                    <p>Silakan lengkapi formulir pendaftaran melalui website kami.</p>
                    @if(!$internshipProgram->is_expired && !$internshipProgram->is_quota_full)
                    <button class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#registrationModal">
                        <i class="fas fa-user-plus me-2"></i>Daftar Program
                    </button>
                    @endif
                    @endif
                    @endif
                </div>
            </div>

            <!-- Program Timeline -->
            @if($internshipProgram->timeline && count($internshipProgram->timeline) > 0)
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Timeline Program</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @foreach($internshipProgram->timeline as $event)
                        <div class="d-flex mb-2">
                            <div class="flex-shrink-0">
                                <i class="fas fa-circle text-info" style="font-size: 0.5rem;"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <strong>{{ $event['date'] }}</strong>
                                <p class="mb-0">{{ $event['description'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Share -->
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Bagikan Program</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-around">
                        <a href="#" class="btn btn-outline-primary btn-sm">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="btn btn-outline-info btn-sm">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="btn btn-outline-success btn-sm">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="#" class="btn btn-outline-danger btn-sm">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Registration Modal -->
@if(!$internshipProgram->is_expired && !$internshipProgram->is_quota_full)
<div class="modal fade" id="registrationModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Daftar Program - {{ $internshipProgram->title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="registrationForm">
                    @csrf
                    <input type="hidden" name="internship_program_id" value="{{ $internshipProgram->id }}">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap *</label>
                            <input type="text" class="form-control" name="student_name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIM *</label>
                            <input type="text" class="form-control" name="student_id" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Program Studi *</label>
                            <input type="text" class="form-control" name="study_program" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Semester *</label>
                            <input type="number" class="form-control" name="semester" min="1" max="14" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nomor Telepon *</label>
                            <input type="tel" class="form-control" name="phone" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Motivasi Mengikuti Program *</label>
                        <textarea class="form-control" name="motivation" rows="4" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">CV (PDF) *</label>
                        <input type="file" class="form-control" name="cv" accept=".pdf" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Transkrip Nilai (PDF)</label>
                        <input type="file" class="form-control" name="transcript" accept=".pdf">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="registrationForm" class="btn btn-primary">Daftar Program</button>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@section('scripts')
<script>
    // Registration form handling would be implemented here
    document.getElementById('registrationForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        // Implementation for form submission
        alert('Fitur pendaftaran akan segera tersedia!');
    });
</script>
@endsection