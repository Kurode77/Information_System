@extends('layouts.app')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('career-opportunities') }}">Lowongan Kerja</a></li>
            <li class="breadcrumb-item active">{{ $careerOpportunity->title }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h2 class="mb-0">{{ $careerOpportunity->title }}</h2>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h4>{{ $careerOpportunity->company_name }}</h4>
                            <div class="d-flex flex-wrap gap-2 mb-2">
                                <span class="badge bg-{{ $careerOpportunity->type === 'job' ? 'primary' : 'success' }}">
                                    {{ $careerOpportunity->type === 'job' ? 'Lowongan Kerja' : 'Magang' }}
                                </span>
                                <span class="badge bg-secondary">{{ $careerOpportunity->work_type }}</span>
                                <span class="badge bg-info">{{ $careerOpportunity->employment_type }}</span>
                                <span class="badge bg-warning">{{ $careerOpportunity->location }}</span>
                                @if($careerOpportunity->is_featured)
                                <span class="badge bg-danger">Featured</span>
                                @endif
                            </div>
                        </div>
                        <img src="{{ $careerOpportunity->getCompanyLogoUrl() }}" alt="{{ $careerOpportunity->company_name }}" 
                             class="rounded" style="width: 100px; height: 100px; object-fit: cover;">
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p><strong><i class="fas fa-calendar me-2"></i>Deadline:</strong> {{ $careerOpportunity->formatted_deadline }}</p>
                            <p><strong><i class="fas fa-clock me-2"></i>Jenis Kerja:</strong> {{ $careerOpportunity->work_type }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong><i class="fas fa-briefcase me-2"></i>Status:</strong> {{ $careerOpportunity->employment_type }}</p>
                            <p><strong><i class="fas fa-eye me-2"></i>Dilihat:</strong> {{ $careerOpportunity->view_count }} kali</p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h4>Deskripsi Pekerjaan</h4>
                        <div class="content">{!! $careerOpportunity->description !!}</div>
                    </div>

                    @if($careerOpportunity->requirements && count($careerOpportunity->requirements) > 0)
                    <div class="mb-4">
                        <h4>Persyaratan</h4>
                        <ul>
                            @foreach($careerOpportunity->requirements as $requirement)
                            <li>{{ $requirement }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if($careerOpportunity->benefits && count($careerOpportunity->benefits) > 0)
                    <div class="mb-4">
                        <h4>Benefit</h4>
                        <ul>
                            @foreach($careerOpportunity->benefits as $benefit)
                            <li>{{ $benefit }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if($careerOpportunity->salary_range)
                    <div class="alert alert-info">
                        <h5><i class="fas fa-money-bill-wave me-2"></i>Gaji</h5>
                        <p class="mb-0">{{ $careerOpportunity->salary_range }}</p>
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
                        <img src="{{ $careerOpportunity->getCompanyLogoUrl() }}" alt="{{ $careerOpportunity->company_name }}" 
                             class="img-fluid rounded" style="max-height: 100px;">
                    </div>
                    <h6>{{ $careerOpportunity->company_name }}</h6>
                    @if($careerOpportunity->company_email)
                    <p><i class="fas fa-envelope me-2"></i>{{ $careerOpportunity->company_email }}</p>
                    @endif
                    @if($careerOpportunity->company_phone)
                    <p><i class="fas fa-phone me-2"></i>{{ $careerOpportunity->company_phone }}</p>
                    @endif
                    @if($careerOpportunity->company_website)
                    <p><i class="fas fa-globe me-2"></i>
                        <a href="{{ $careerOpportunity->company_website }}" target="_blank">Website Perusahaan</a>
                    </p>
                    @endif
                </div>
            </div>

            <!-- Application Info -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Cara Melamar</h5>
                </div>
                <div class="card-body">
                    @if($careerOpportunity->is_expired)
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>Lowongan ini sudah ditutup.
                    </div>
                    @else
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>Lowongan masih terbuka hingga {{ $careerOpportunity->formatted_deadline }}
                    </div>

                    @if($careerOpportunity->is_external_application)
                    <p>Untuk melamar posisi ini, silakan kunjungi link berikut:</p>
                    <a href="{{ $careerOpportunity->external_link }}" class="btn btn-primary w-100" target="_blank">
                        <i class="fas fa-external-link-alt me-2"></i>Lamar Sekarang
                    </a>
                    @else
                    <p>Silakan lengkapi formulir lamaran melalui website kami.</p>
                    <button class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#applicationModal">
                        <i class="fas fa-paper-plane me-2"></i>Ajukan Lamaran
                    </button>
                    @endif
                    @endif
                </div>
            </div>

            <!-- Share -->
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Bagikan Lowongan</h5>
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

<!-- Application Modal -->
@if(!$careerOpportunity->is_expired && $careerOpportunity->is_internal_application)
<div class="modal fade" id="applicationModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ajukan Lamaran - {{ $careerOpportunity->title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="applicationForm">
                    @csrf
                    <input type="hidden" name="career_opportunity_id" value="{{ $careerOpportunity->id }}">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap *</label>
                            <input type="text" class="form-control" name="applicant_name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="applicant_email" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="tel" class="form-control" name="applicant_phone">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Upload CV (PDF) *</label>
                            <input type="file" class="form-control" name="cv" accept=".pdf" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Surat Lamaran</label>
                        <textarea class="form-control" name="cover_letter" rows="4"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">File Tambahan (Opsional)</label>
                        <input type="file" class="form-control" name="additional_files[]" multiple>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="applicationForm" class="btn btn-primary">Kirim Lamaran</button>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@section('scripts')
<script>
    // Application form handling would be implemented here
    document.getElementById('applicationForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        // Implementation for form submission
        alert('Fitur lamaran akan segera tersedia!');
    });
</script>
@endsection