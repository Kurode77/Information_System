<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin CDC Polibatam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('styles')
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="bg-dark text-white vh-100 position-fixed" style="width: 250px;">
            <div class="p-3">
                <h4 class="text-center">CDC Polibatam</h4>
                <hr class="bg-light">
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link text-white @if(Request::is('admin/dashboard')) active @endif">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.career-opportunities.index') }}" class="nav-link text-white @if(Request::is('admin/career-opportunities*')) active @endif">
                            <i class="fas fa-briefcase me-2"></i> Peluang Karir
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.internship-programs.index') }}" class="nav-link text-white @if(Request::is('admin/internship-programs*')) active @endif">
                            <i class="fas fa-graduation-cap me-2"></i> Magang & MBKM
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.news.index') }}" class="nav-link text-white @if(Request::is('admin/news*')) active @endif">
                            <i class="fas fa-newspaper me-2"></i> Berita
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.about.index') }}" class="nav-link text-white @if(Request::is('admin/about*')) active @endif">
                            <i class="fas fa-info-circle me-2"></i> Halaman Tentang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.contact.index') }}" class="nav-link text-white @if(Request::is('admin/contact*')) active @endif">
                            <i class="fas fa-address-book me-2"></i> Informasi Kontak
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.subscribers.index') }}" class="nav-link text-white @if(Request::is('admin/subscribers*')) active @endif">
                            <i class="fas fa-users me-2"></i> Newsletter
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.settings.index') }}" class="nav-link text-white @if(Request::is('admin/settings*')) active @endif">
                            <i class="fas fa-cog me-2"></i> Pengaturan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.job-applications.index') }}" class="nav-link text-white @if(Request::is('admin/job-applications*')) active @endif">
                            <i class="fas fa-file-alt me-2"></i> Lamaran Kerja
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.internship-registrations.index') }}" class="nav-link text-white @if(Request::is('admin/internship-registrations*')) active @endif">
                            <i class="fas fa-clipboard-list me-2"></i> Pendaftaran Magang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.users.index') }}" class="nav-link text-white @if(Request::is('admin/users*')) active @endif">
                            <i class="fas fa-user-cog me-2"></i> Admin Users
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-grow-1" style="margin-left: 250px;">
            <!-- Top Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
                <div class="container-fluid">
                    <button class="btn btn-sm btn-outline-secondary" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="ms-auto d-flex align-items-center">
                        <span class="me-3">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                        </form>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <div class="container-fluid p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            const sidebar = document.querySelector('.bg-dark');
            const mainContent = document.querySelector('.flex-grow-1');
            
            if (sidebar.style.display === 'none') {
                sidebar.style.display = 'block';
                mainContent.style.marginLeft = '250px';
            } else {
                sidebar.style.display = 'none';
                mainContent.style.marginLeft = '0';
            }
        });
    </script>
    @stack('scripts')
</body>
</html>