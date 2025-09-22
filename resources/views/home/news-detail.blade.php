@extends('layouts.app')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('news') }}">Berita</a></li>
            <li class="breadcrumb-item active">{{ $news->title }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <article>
                <header class="mb-4">
                    <span class="badge bg-primary mb-2">{{ $news->category->name ?? 'Umum' }}</span>
                    <h1 class="display-6">{{ $news->title }}</h1>
                    
                    <div class="d-flex flex-wrap align-items-center text-muted mb-3">
                        <div class="me-3">
                            <i class="fas fa-calendar me-1"></i>{{ $news->formatted_published_at }}
                        </div>
                        <div class="me-3">
                            <i class="fas fa-clock me-1"></i>{{ $news->read_time }} min baca
                        </div>
                        <div class="me-3">
                            <i class="fas fa-eye me-1"></i>{{ $news->view_count }} views
                        </div>
                        @if($news->author)
                        <div>
                            <i class="fas fa-user me-1"></i>Oleh {{ $news->author->name }}
                        </div>
                        @endif
                    </div>

                    @if($news->featured_image_url)
                    <img src="{{ $news->featured_image_url }}" alt="{{ $news->title }}" 
                         class="img-fluid rounded mb-4" style="max-height: 400px; width: 100%; object-fit: cover;">
                    @endif

                    @if($news->excerpt)
                    <div class="lead bg-light p-3 rounded">
                        {{ $news->excerpt }}
                    </div>
                    @endif
                </header>

                <div class="content mb-5">
                    {!! $news->content !!}
                </div>

                <!-- Tags -->
                @if($news->tags && count($news->tags) > 0)
                <div class="mb-5">
                    <strong>Tags:</strong>
                    @foreach($news->tags as $tag)
                        <a href="{{ route('news', ['tag' => $tag]) }}" 
                        class="badge bg-secondary text-decoration-none me-1">
                            {{ ucfirst($tag) }}
                        </a>
                    @endforeach
                </div>
                @endif

                <!-- Share -->
                <div class="card mb-5">
                    <div class="card-body text-center">
                        <h5 class="card-title">Bagikan Berita Ini</h5>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="#" class="btn btn-primary btn-sm">
                                <i class="fab fa-facebook me-1"></i>Facebook
                            </a>
                            <a href="#" class="btn btn-info btn-sm">
                                <i class="fab fa-twitter me-1"></i>Twitter
                            </a>
                            <a href="#" class="btn btn-success btn-sm">
                                <i class="fab fa-whatsapp me-1"></i>WhatsApp
                            </a>
                            <a href="#" class="btn btn-danger btn-sm">
                                <i class="fab fa-instagram me-1"></i>Instagram
                            </a>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Related News -->
            @if($relatedNews && count($relatedNews) > 0)
            <section class="mb-5">
                <h3 class="mb-4">Berita Terkait</h3>
                <div class="row">
                    @foreach($relatedNews as $related)
                    <div class="col-md-6 mb-3">
                        <div class="card card-hover h-100">
                            <img src="{{ $related->featured_image_url }}" class="card-img-top" alt="{{ $related->title }}" 
                                 style="height: 150px; object-fit: cover;">
                            <div class="card-body">
                                <h6 class="card-title">{{ $related->title }}</h6>
                                <small class="text-muted">{{ $related->formatted_published_at }}</small>
                            </div>
                            <div class="card-footer bg-transparent">
                                <a href="{{ route('news.show', $related->slug) }}" class="btn btn-outline-primary btn-sm">
                                    Baca Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </section>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- About Author -->
            @if($news->author)
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Tentang Penulis</h5>
                </div>
                <div class="card-body text-center">
                    <img src="{{ $news->author->avatar_url ?? 'https://via.placeholder.com/100' }}" 
                         alt="{{ $news->author->name }}" class="rounded-circle mb-3" style="width: 100px; height: 100px; object-fit: cover;">
                    <h6>{{ $news->author->name }}</h6>
                    @if($news->author->bio)
                    <p class="text-muted">{{ $news->author->bio }}</p>
                    @endif
                </div>
            </div>
            @endif

            <!-- Latest News -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Berita Terbaru</h5>
                </div>
                <div class="card-body">
                    
                </div>
            </div>

            <!-- Categories -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Kategori</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        
                    </div>
                </div>
            </div>

            <!-- Newsletter -->
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Newsletter</h5>
                </div>
                <div class="card-body">
                    <p>Dapatkan update berita terbaru langsung ke email Anda</p>
                    <form id="sidebarNewsletterForm">
                        @csrf
                        <div class="mb-3">
                            <input type="email" class="form-control" placeholder="Email Anda" required>
                        </div>
                        <button type="submit" class="btn btn-warning w-100">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Sidebar newsletter form
    document.getElementById('sidebarNewsletterForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const email = this.querySelector('input[type="email"]').value;
        
        fetch('{{ route("subscribe-newsletter") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({email: email})
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message);
            if (data.success) {
                this.reset();
            }
        });
    });
</script>
@endsection