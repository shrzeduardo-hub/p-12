@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-9">
            <h1 class="mb-4">Semua Berita</h1>

            @if($articles->count() > 0)
                <div class="row">
                    @foreach($articles as $article)
                        <div class="col-md-12 mb-4">
                            <div class="card h-100 shadow-sm">
                                <div class="row g-0">
                                    <div class="col-md-4">
                                        @if($article->image_url)
                                            <img src="{{ $article->image_url }}" class="img-fluid rounded-start" alt="{{ $article->title }}">
                                        @else
                                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                                                <i class="fas fa-image fa-3x"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="card-title">
                                                <a href="{{ route('articles.show', $article->slug) }}" class="text-decoration-none">
                                                    {{ $article->title }}
                                                </a>
                                            </h5>
                                            <p class="card-text text-muted small">
                                                <i class="fas fa-folder"></i>
                                                <a href="{{ route('articles.category', $article->category->slug) }}" class="text-muted text-decoration-none">
                                                    {{ $article->category->name }}
                                                </a>
                                                |
                                                <i class="fas fa-user"></i> {{ $article->author->name }}
                                                |
                                                <i class="fas fa-calendar"></i> {{ $article->published_at->format('d M Y') }}
                                                |
                                                <i class="fas fa-eye"></i> {{ $article->views }} views
                                            </p>
                                            <p class="card-text">{{ Str::limit($article->excerpt ?? $article->content, 150) }}</p>
                                            <a href="{{ route('articles.show', $article->slug) }}" class="btn btn-primary btn-sm">
                                                Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <nav aria-label="Page navigation">
                    {{ $articles->links() }}
                </nav>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Belum ada artikel yang dipublikasikan.
                </div>
            @endif
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Kategori</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        @foreach($categories as $category)
                            <li class="mb-2">
                                <a href="{{ route('articles.category', $category->slug) }}" class="text-decoration-none">
                                    {{ $category->name }}
                                    <span class="badge bg-secondary">{{ $category->articles_count }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            @auth
                <div class="card shadow-sm mt-3">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Menu Admin</h5>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('articles.create') }}" class="btn btn-success btn-sm w-100 mb-2">
                            <i class="fas fa-plus"></i> Buat Artikel
                        </a>
                        <a href="{{ route('categories.create') }}" class="btn btn-success btn-sm w-100">
                            <i class="fas fa-plus"></i> Buat Kategori
                        </a>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</div>
@endsection
