<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Web Berita') }}</title>

        <!-- Bootstrap CDN -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        
        <style>
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }
            
            .navbar-brand {
                font-weight: bold;
                font-size: 1.3rem;
            }

            .card:hover {
                transform: translateY(-5px);
                box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important;
            }
        </style>
    </head>
    <body class="bg-light">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <i class="fas fa-newspaper" style="color: #0056b3;"></i> {{ config('app.name', 'Web Berita') }}
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('articles.index') }}">Berita</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('categories.index') }}">Kategori</a>
                        </li>
                        @auth
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('articles.create') }}">+ Buat Berita</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                                    {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="{{ route('home') }}">Dashboard</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">Login</a>
                            </li>
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">Register</a>
                                </li>
                            @endif
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>

        <section style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 100px 0; text-align: center;">
            <div class="container">
                <h1 style="font-size: 3.5rem; font-weight: bold; margin-bottom: 20px;">Portal Berita Terkini</h1>
                <p style="font-size: 1.2rem; margin-bottom: 30px;">Dapatkan informasi terbaru dari berbagai kategori berita yang menarik</p>
                <a href="{{ route('articles.index') }}" class="btn btn-light btn-lg">
                    <i class="fas fa-newspaper"></i> Baca Berita Terbaru
                </a>
            </div>
        </section>

        <section style="background-color: #f8f9fa; padding: 50px 0;">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 text-center" style="padding: 20px;">
                        <i class="fas fa-newspaper" style="font-size: 3rem; color: #667eea;"></i>
                        <h2 style="font-size: 2.5rem; color: #667eea; font-weight: bold;">{{ \App\Models\Article::where('is_published', true)->count() }}</h2>
                        <p>Berita Dipublikasikan</p>
                    </div>
                    <div class="col-md-4 text-center" style="padding: 20px;">
                        <i class="fas fa-folder-open" style="font-size: 3rem; color: #667eea;"></i>
                        <h2 style="font-size: 2.5rem; color: #667eea; font-weight: bold;">{{ \App\Models\Category::count() }}</h2>
                        <p>Kategori Berita</p>
                    </div>
                    <div class="col-md-4 text-center" style="padding: 20px;">
                        <i class="fas fa-users" style="font-size: 3rem; color: #667eea;"></i>
                        <h2 style="font-size: 2.5rem; color: #667eea; font-weight: bold;">{{ \App\Models\User::count() }}</h2>
                        <p>Penulis Berita</p>
                    </div>
                </div>
            </div>
        </section>

        <section style="padding: 50px 0;">
            <div class="container">
                <h2 class="mb-4">Berita Terbaru</h2>
                <div class="row">
                    @php
                        $latestArticles = \App\Models\Article::where('is_published', true)
                            ->orderBy('published_at', 'desc')
                            ->limit(6)
                            ->get();
                    @endphp
                    @forelse($latestArticles as $article)
                        <div class="col-md-4 mb-4">
                            <div class="card h-100" style="border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                @if($article->image_url)
                                    <img src="{{ $article->image_url }}" class="card-img-top" alt="{{ $article->title }}">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <i class="fas fa-image fa-3x text-muted"></i>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <span style="display: inline-block; padding: 8px 16px; background-color: #0056b3; color: white; border-radius: 20px; font-size: 0.85rem; margin: 5px;">
                                        {{ $article->category->name }}
                                    </span>
                                    <h5 class="card-title mt-2">
                                        <a href="{{ route('articles.show', $article->slug) }}" class="text-decoration-none text-dark">
                                            {{ $article->title }}
                                        </a>
                                    </h5>
                                    <p class="card-text text-muted small">
                                        {{ $article->published_at->format('d M Y') }} | 
                                        <i class="fas fa-eye"></i> {{ $article->views }} views
                                    </p>
                                    <p class="card-text">{{ Str::limit($article->excerpt ?? $article->content, 80) }}</p>
                                </div>
                                <div class="card-footer bg-white border-top-0">
                                    <a href="{{ route('articles.show', $article->slug) }}" class="btn btn-primary btn-sm w-100">
                                        Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> Belum ada berita yang dipublikasikan.
                            </div>
                        </div>
                    @endforelse
                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('articles.index') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-list"></i> Lihat Semua Berita
                    </a>
                </div>
            </div>
        </section>

        <section style="background-color: #f8f9fa; padding: 50px 0;">
            <div class="container">
                <h2 class="mb-4">Kategori Berita</h2>
                <div class="row">
                    @php
                        $categories = \App\Models\Category::withCount('articles')->get();
                    @endphp
                    @foreach($categories as $category)
                        <div class="col-md-4 mb-4">
                            <a href="{{ route('articles.category', $category->slug) }}" class="text-decoration-none">
                                <div class="card h-100" style="border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">{{ $category->name }}</h5>
                                        <p class="card-text text-muted">
                                            <strong>{{ $category->articles_count }}</strong> Artikel
                                        </p>
                                        @if($category->description)
                                            <p class="card-text small">{{ Str::limit($category->description, 50) }}</p>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <footer class="bg-dark text-white py-4 mt-5">
            <div class="container text-center">
                <p class="mb-0">&copy; 2026 {{ config('app.name', 'Web Berita') }}. Semua hak cipta dilindungi.</p>
                <p class="text-muted small">Portal berita terpercaya untuk informasi terkini</p>
            </div>
        </footer>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
