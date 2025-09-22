@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col">
            <h1>Berita & Informasi Terkini</h1>
            <p class="text-muted">Update terbaru seputar karir, lowongan, dan kegiatan CDC Polibatam</p>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('news') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-6">
                        <input type="text" name="search" class="form-control" placeholder="Cari berita..." 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="category" class="form-select">
                            <option value="">Semua Kategori</option>
                            
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">Cari</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <!-- News List -->
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <p class="mb-0">Menampilkan {{ $news->total() }} berita</p>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        Urutkan
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="?sort=latest">Terbaru</a></li>
                        <li><a class="dropdown-item" href="?sort=popular">Paling Populer</a></li>
                        <li><a class="dropdown-item" href="?sort=featured">Featured</a></li>
                    </ul>
                </div>
            </div>

            @forelse($news as $item)
            <div class="card mb-4 card-hover">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img src="{{ $item->featured_image_url }}" class="img-fluid h-100" alt="{{ $item->title }}" 
                             style="object-fit: cover; min-height: 200px;">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-secondary">{{ $item->category->name ?? 'Umum' }}</span>
                                <small class="text-muted">{{ $item->formatted_published_at }}</small>
                            </div>
                            <h5 class="card-title">{{ $item->title }}</h5>
                            <p class="card-text">{{ $item->excerpt_or_content }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>{{ $item->read_time }} min baca
                                    </small>
                                    <small class="text-muted ms-3">
                                        <i class="fas fa-eye me-1"></i>{{ $item->view_count }} views
                                    </small>
                                </div>
                                <a href="{{ route('news.show', $item->slug) }}" class="btn btn-outline-primary btn-sm">
                                    Baca Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle me-2"></i>Tidak ada berita yang ditemukan.
            </div>
            @endforelse

            <!-- Pagination -->
            @if($news->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $news->links() }}
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Categories -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Kategori Berita</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <a href="{{ route('news') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            Semua Kategori
                            
                        </a>
                        
                    </div>
                </div>
            </div>

            <!-- Popular News -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Berita Populer</h5>
                </div>
                <div class="card-body">
                    
                </div>
            </div>

            <!-- Tags -->
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Tags Populer</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection