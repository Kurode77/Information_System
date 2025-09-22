@extends('layouts.app')

@section('content')
    <!-- Page Header -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="display-4 fw-bold">Hubungi Kami</h1>
                    <p class="lead">Career Development Center Politeknik Negeri Batam</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Information -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="row">
                        @if($contactInfo->has('address'))
                            <div class="col-md-6 mb-4">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body text-center">
                                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                             style="width: 60px; height: 60px;">
                                            <i class="fas fa-map-marker-alt fa-lg text-white"></i>
                                        </div>
                                        <h5 class="card-title fw-bold">Alamat</h5>
                                        @foreach($contactInfo['address'] as $address)
                                            <p class="card-text">
                                                <strong>{{ $address->label }}:</strong><br>
                                                {{ $address->value }}
                                                @if($address->description)
                                                    <br><small class="text-muted">{{ $address->description }}</small>
                                                @endif
                                            </p>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($contactInfo->has('phone'))
                            <div class="col-md-6 mb-4">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body text-center">
                                        <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                             style="width: 60px; height: 60px;">
                                            <i class="fas fa-phone fa-lg text-white"></i>
                                        </div>
                                        <h5 class="card-title fw-bold">Telepon</h5>
                                        @foreach($contactInfo['phone'] as $phone)
                                            <p class="card-text">
                                                <strong>{{ $phone->label }}:</strong><br>
                                                <a href="{{ $phone->clickable_value }}" class="text-decoration-none">
                                                    {{ $phone->formatted_value }}
                                                </a>
                                                @if($phone->description)
                                                    <br><small class="text-muted">{{ $phone->description }}</small>
                                                @endif
                                            </p>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($contactInfo->has('email'))
                            <div class="col-md-6 mb-4">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body text-center">
                                        <div class="bg-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                             style="width: 60px; height: 60px;">
                                            <i class="fas fa-envelope fa-lg text-white"></i>
                                        </div>
                                        <h5 class="card-title fw-bold">Email</h5>
                                        @foreach($contactInfo['email'] as $email)
                                            <p class="card-text">
                                                <strong>{{ $email->label }}:</strong><br>
                                                <a href="{{ $email->clickable_value }}" class="text-decoration-none">
                                                    {{ $email->formatted_value }}
                                                </a>
                                                @if($email->description)
                                                    <br><small class="text-muted">{{ $email->description }}</small>
                                                @endif
                                            </p>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($contactInfo->has('social_media'))
                            <div class="col-md-6 mb-4">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body text-center">
                                        <div class="bg-info rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                             style="width: 60px; height: 60px;">
                                            <i class="fas fa-share-alt fa-lg text-white"></i>
                                        </div>
                                        <h5 class="card-title fw-bold">Media Sosial</h5>
                                        <div class="d-flex justify-content-center flex-wrap gap-2">
                                            @foreach($contactInfo['social_media'] as $social)
                                                <a href="{{ $social->clickable_value }}" 
                                                   target="_blank" 
                                                   class="btn btn-outline-primary btn-sm d-flex align-items-center"
                                                   title="{{ $social->label }}">
                                                    <i class="{{ $social->icon_class }} me-1"></i>
                                                    {{ $social->label }}
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card border-0 shadow">
                        <div class="card-header bg-primary text-white py-3">
                            <h3 class="card-title mb-0">Kirim Pesan kepada Kami</h3>
                        </div>
                        <div class="card-body p-4">
                            <form id="contactForm" method="POST" action="">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Nomor Telepon</label>
                                        <input type="tel" class="form-control" id="phone" name="phone">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="subject" class="form-label">Subjek <span class="text-danger">*</span></label>
                                        <select class="form-select" id="subject" name="subject" required>
                                            <option value="">Pilih Subjek...</option>
                                            <option value="informasi_karir">Informasi Karir</option>
                                            <option value="program_magang">Program Magang</option>
                                            <option value="mbkm">Program MBKM</option>
                                            <option value="kerjasama_perusahaan">Kerjasama Perusahaan</option>
                                            <option value="lainnya">Lainnya</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="message" class="form-label">Pesan <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="newsletter" name="newsletter">
                                        <label class="form-check-label" for="newsletter">
                                            Saya ingin berlangganan newsletter informasi karir
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary btn-lg px-5">
                                        <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                                    </button>
                                </div>
                            </form>
                            
                            <div id="formMessage" class="mt-3"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h3 class="text-center mb-4">Lokasi Kampus Polibatam</h3>
                    <div class="ratio ratio-16x9">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.424258200889!2d104.03294931475387!3d1.1324279992092228!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d989f5d7a1d3a5%3A0x6a5f7b7d0a3a3a3a!2sPoliteknik%20Negeri%20Batam!5e0!3m2!1sen!2sid!4v1641234567890!5m2!1sen!2sid" 
                            width="600" 
                            height="450" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;
            
            // Show loading state
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mengirim...';
            submitButton.disabled = true;
            
            fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const messageDiv = document.getElementById('formMessage');
                
                if (data.success) {
                    messageDiv.innerHTML = `
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>${data.message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    `;
                    this.reset();
                } else {
                    messageDiv.innerHTML = `
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>${data.message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    `;
                }
            })
            .catch(error => {
                document.getElementById('formMessage').innerHTML = `
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>Terjadi kesalahan. Silakan coba lagi.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `;
            })
            .finally(() => {
                submitButton.innerHTML = originalText;
                submitButton.disabled = false;
            });
        });
    </script>
@endsection