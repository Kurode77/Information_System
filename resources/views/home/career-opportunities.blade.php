@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col">
            <h1>Lowongan Kerja & Magang</h1>
            <p class="text-muted">Temukan peluang karir yang sesuai dengan minat dan keahlian Anda</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('career-opportunities') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Cari lowongan atau perusahaan..." 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="type" class="form-select">
                            <option value="">Semua Tipe</option>
                            <option value="job" {{ request('type') == 'job' ? 'selected' : '' }}>Lowongan Kerja</option>
                            <option value="internship" {{ request('type') == 'internship' ? 'selected' : '' }}>Magang</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="work_type" class="form-select">
                            <option value="">Semua Jenis Kerja</option>
                            <option value="onsite" {{ request('work_type') == 'onsite' ? 'selected' : '' }}>Onsite</option>
                            <option value="remote" {{ request('work_type') == 'remote' ? 'selected' : '' }}>Remote</option>
                            <option value="hybrid" {{ request('work_type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="employment_type" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="full_time" {{ request('employment_type') == 'full_time' ? 'selected' : '' }}>Full Time</option>
                            <option value="part_time" {{ request('employment_type') == 'part_time' ? 'selected' : '' }}>Part Time</option>
                            <option value="contract" {{ request('employment_type') == 'contract' ? 'selected' : '' }}>Kontrak</option>
                            <option value="freelance" {{ request('employment_type') == 'freelance' ? 'selected' : '' }}>Freelance</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Results -->
    <div class="row">
        <div class="col">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <p class="mb-0">Menampilkan {{ $careerOpportunities->total() }} lowongan</p>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        Urutkan
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="?sort=latest">Terbaru</a></li>
                        <li><a class="dropdown-item" href="?sort=deadline">Deadline Terdekat</a></li>
                    </ul>
                </div>
            </div>

            @forelse($careerOpportunities as $opportunity)
            <div class="card mb-3 card-hover">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <img src="{{ $opportunity->getCompanyLogoUrl() }}" alt="{{ $opportunity->company_name }}" 
                                 class="img-fluid rounded" style="max-height: 80px;">
                        </div>
                        <div class="col-md-8">
                            <h5 class="card-title">{{ $opportunity->title }}</h5>
                            <h6 class="card-subtitle mb-2 text-muted">{{ $opportunity->company_name }}</h6>
                            <div class="d-flex flex-wrap gap-2 mb-2">
                                <span class="badge bg-{{ $opportunity->type === 'job' ? 'primary' : 'success' }}">
                                    {{ $opportunity->type === 'job' ? 'Lowongan Kerja' : 'Magang' }}
                                </span>
                                <span class="badge bg-secondary">{{ $opportunity->work_type }}</span>
                                <span class="badge bg-info">{{ $opportunity->employment_type }}</span>
                                <span class="badge bg-warning">{{ $opportunity->location }}</span>
                                @if($opportunity->is_featured)
                                <span class="badge bg-danger">Featured</span>
                                @endif
                            </div>
                            <p class="card-text text-muted">
                                <small>
                                    <i class="fas fa-calendar me-1"></i>Deadline: {{ $opportunity->formatted_deadline }}
                                    <span class="mx-2">|</span>
                                    <i class="fas fa-eye me-1"></i>{{ $opportunity->view_count }} views
                                </small>
                            </p>
                        </div>
                        <div class="col-md-2 text-end">
                            <a href="{{ route('career-opportunity.show', $opportunity->id) }}" class="btn btn-primary">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle me-2"></i>Tidak ada lowongan yang ditemukan dengan filter yang dipilih.
            </div>
            @endforelse

            <!-- Pagination -->
            @if($careerOpportunities->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $careerOpportunities->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection