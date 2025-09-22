@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col">
            <h1>Program Magang & MBKM</h1>
            <p class="text-muted">Tingkatkan pengalaman dan skill melalui program magang berkualitas</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('internship-programs') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Cari program atau perusahaan..." 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="type" class="form-select">
                            <option value="">Semua Tipe</option>
                            <option value="internship" {{ request('type') == 'internship' ? 'selected' : '' }}>Magang</option>
                            <option value="mbkm" {{ request('type') == 'mbkm' ? 'selected' : '' }}>MBKM</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Buka</option>
                            <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Tutup</option>
                            <option value="upcoming" {{ request('status') == 'upcoming' ? 'selected' : '' }}>Akan Datang</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="duration" class="form-select">
                            <option value="">Semua Durasi</option>
                            <option value="1-3" {{ request('duration') == '1-3' ? 'selected' : '' }}>1-3 Bulan</option>
                            <option value="4-6" {{ request('duration') == '4-6' ? 'selected' : '' }}>4-6 Bulan</option>
                            <option value="7-12" {{ request('duration') == '7-12' ? 'selected' : '' }}>7-12 Bulan</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-warning w-100">Filter</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Results -->
    <div class="row">
        <div class="col">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <p class="mb-0">Menampilkan {{ $internshipPrograms->total() }} program</p>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        Urutkan
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="?sort=latest">Terbaru</a></li>
                        <li><a class="dropdown-item" href="?sort=deadline">Deadline Terdekat</a></li>
                        <li><a class="dropdown-item" href="?sort=popular">Paling Populer</a></li>
                    </ul>
                </div>
            </div>

            @forelse($internshipPrograms as $program)
            <div class="card mb-3 card-hover">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <img src="{{ $program->getCompanyLogoUrl() }}" alt="{{ $program->company_name }}" 
                                 class="img-fluid rounded" style="max-height: 80px;">
                        </div>
                        <div class="col-md-8">
                            <h5 class="card-title">{{ $program->title }}</h5>
                            <h6 class="card-subtitle mb-2 text-muted">{{ $program->company_name }}</h6>
                            <div class="d-flex flex-wrap gap-2 mb-2">
                                <span class="badge bg-{{ $program->type === 'internship' ? 'warning' : 'info' }}">
                                    {{ $program->type === 'internship' ? 'Magang' : 'MBKM' }}
                                </span>
                                <span class="badge bg-secondary">{{ $program->work_type }}</span>
                                <span class="badge bg-success">{{ $program->duration }}</span>
                                <span class="badge bg-warning">{{ $program->location }}</span>
                                @if($program->is_featured)
                                <span class="badge bg-danger">Featured</span>
                                @endif
                                @if($program->has_quota)
                                <span class="badge bg-{{ $program->is_quota_full ? 'danger' : 'success' }}">
                                    Kuota: {{ $program->current_registrations }}/{{ $program->quota }}
                                </span>
                                @endif
                            </div>
                            <p class="card-text text-muted">
                                <small>
                                    <i class="fas fa-calendar me-1"></i>Pendaftaran: {{ $program->formatted_registration_deadline }}
                                    <span class="mx-2">|</span>
                                    <i class="fas fa-eye me-1"></i>{{ $program->view_count }} views
                                    <span class="mx-2">|</span>
                                    <i class="fas fa-users me-1"></i>{{ $program->registration_count }} pendaftar
                                </small>
                            </p>
                        </div>
                        <div class="col-md-2 text-end">
                            <a href="{{ route('internship-program.show', $program->id) }}" class="btn btn-warning">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle me-2"></i>Tidak ada program yang ditemukan dengan filter yang dipilih.
            </div>
            @endforelse

            <!-- Pagination -->
            @if($internshipPrograms->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $internshipPrograms->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection