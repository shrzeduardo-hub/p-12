@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <a href="{{ route('categories.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="card-title">{{ $category->name }}</h1>
                    @if($category->description)
                        <p class="card-text text-muted">{{ $category->description }}</p>
                    @endif
                    <p class="text-muted">
                        <i class="fas fa-file"></i> {{ $category->articles_count }} artikel
                    </p>
                </div>
            </div>
        </div>
    </div>

    @if($articles->count() > 0)
        <h3 class="mb-3">Artikel dalam Kategori Ini</h3>
        <div class="row">
            @foreach($articles as $article)
                <div class="col-md-6 mb-3">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="{{ route('articles.show', $article->slug) }}" class="text-decoration-none">
                                    {{ $article->title }}
                                </a>
                            </h5>
                            <p class="card-text small text-muted">
                                {{ $article->author->name }} | {{ $article->published_at->format('d M Y') }}
                            </p>
                            <p class="card-text">{{ Str::limit($article->excerpt ?? $article->content, 100) }}</p>
                            <a href="{{ route('articles.show', $article->slug) }}" class="btn btn-primary btn-sm">
                                Baca <i class="fas fa-arrow-right"></i>
                            </a>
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
@endsection
