@extends('layouts.app')

@section('content')
    <!-- Page Header -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="display-4 fw-bold">Tentang CDC Polibatam</h1>
                    <p class="lead">Career Development Center Politeknik Negeri Batam</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Sections -->
    <section class="py-5">
        <div class="container">
            @forelse($aboutSections as $section)
                <div class="row align-items-center mb-5 @if($loop->even) flex-row-reverse @endif">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        @if($section->featured_image_url)
                            <img src="{{ $section->featured_image_url }}" alt="{{ $section->section_title }}" 
                                 class="img-fluid rounded shadow" style="max-height: 400px; width: 100%; object-fit: cover;">
                        @endif
                        
                        @if($section->gallery_images && count($section->gallery_images) > 0)
                            <div class="row mt-3">
                                @foreach(array_slice($section->gallery_images, 0, 3) as $galleryImage)
                                    <div class="col-4">
                                        <img src="{{ asset('storage/' . $galleryImage) }}" 
                                             alt="Gallery Image {{ $loop->iteration }}"
                                             class="img-fluid rounded" style="height: 100px; width: 100%; object-fit: cover;">
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="ps-lg-4">
                            <h2 class="h3 fw-bold text-primary mb-3">{{ $section->section_title }}</h2>
                            <div class="content-text">
                                {!! $section->content !!}
                            </div>
                            
                            @if($section->updated_by && $section->updater)
                                <div class="mt-3 pt-3 border-top">
                                    <small class="text-muted">
                                        <i class="fas fa-user-edit me-1"></i>
                                        Terakhir diperbarui oleh: {{ $section->updater->name }}
                                        pada {{ $section->updated_at->format('d F Y') }}
                                    </small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                @if(!$loop->last)
                    <hr class="my-5">
                @endif
            @empty
                <div class="row">
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle me-2"></i>
                            Konten halaman tentang kami sedang dalam proses persiapan.
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <div class="card border-0 bg-white shadow-sm">
                        <div class="card-body py-4">
                            <i class="fas fa-briefcase fa-2x text-primary mb-3"></i>
                            <h3 class="fw-bold text-primary">50+</h3>
                            <p class="mb-0">Perusahaan Mitra</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card border-0 bg-white shadow-sm">
                        <div class="card-body py-4">
                            <i class="fas fa-user-graduate fa-2x text-success mb-3"></i>
                            <h3 class="fw-bold text-success">1000+</h3>
                            <p class="mb-0">Mahasiswa Terlayani</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card border-0 bg-white shadow-sm">
                        <div class="card-body py-4">
                            <i class="fas fa-handshake fa-2x text-warning mb-3"></i>
                            <h3 class="fw-bold text-warning">200+</h3>
                            <p class="mb-0">Program Success</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card border-0 bg-white shadow-sm">
                        <div class="card-body py-4">
                            <i class="fas fa-trophy fa-2x text-info mb-3"></i>
                            <h3 class="fw-bold text-info">5+</h3>
                            <p class="mb-0">Tahun Pengalaman</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="fw-bold">Tim CDC Polibatam</h2>
                    <p class="lead text-muted">Dedicated team yang siap membantu pengembangan karir Anda</p>
                </div>
            </div>
            
            <div class="row justify-content-center">
                @php
                    $teamMembers = [
                        ['name' => 'Belum ada', 'position' => 'Koordinator CDC', 'email' => '123@polibatam.ac.id'],
                    ];
                @endphp
                
                @foreach($teamMembers as $member)
                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="card h-100 border-0 shadow-sm card-hover">
                            <div class="card-body text-center">
                                <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                     style="width: 80px; height: 80px;">
                                    <i class="fas fa-user fa-2x text-white"></i>
                                </div>
                                <h5 class="card-title fw-bold">{{ $member['name'] }}</h5>
                                <h6 class="card-subtitle mb-2 text-muted">{{ $member['position'] }}</h6>
                                <p class="card-text small">
                                    <i class="fas fa-envelope me-1"></i>{{ $member['email'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        // Add smooth scrolling for internal links
        document.addEventListener('DOMContentLoaded', function() {
            const links = document.querySelectorAll('a[href^="#"]');
            
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const targetId = this.getAttribute('href');
                    const targetElement = document.querySelector(targetId);
                    
                    if (targetElement) {
                        targetElement.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
    </script>
@endsection