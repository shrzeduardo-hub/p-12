@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1>Kategori: {{ $category->name }}</h1>
            @if($category->description)
                <p class="text-muted">{{ $category->description }}</p>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-md-9">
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
                    <i class="fas fa-info-circle"></i> Belum ada artikel dalam kategori ini.
                </div>
            @endif
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Kategori Lainnya</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        @foreach($categories as $cat)
                            <li class="mb-2">
                                <a href="{{ route('articles.category', $cat->slug) }}" 
                                   class="text-decoration-none {{ $cat->id === $category->id ? 'fw-bold text-primary' : '' }}">
                                    {{ $cat->name }}
                                    <span class="badge bg-secondary">{{ $cat->articles_count }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
