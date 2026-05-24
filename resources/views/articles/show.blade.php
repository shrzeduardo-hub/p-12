@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <article>
                @if($article->image_url)
                    <img src="{{ $article->image_url }}" class="img-fluid mb-4 rounded" alt="{{ $article->title }}">
                @endif

                <h1 class="mb-3">{{ $article->title }}</h1>

                <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
                    <div>
                        <p class="mb-0 text-muted">
                            <strong>Oleh:</strong> {{ $article->author->name }}
                        </p>
                        <p class="mb-0 text-muted">
                            <i class="fas fa-calendar"></i> {{ $article->published_at->format('d F Y') }}
                        </p>
                    </div>
                    <div>
                        <p class="mb-0 text-muted">
                            <i class="fas fa-folder"></i>
                            <a href="{{ route('articles.category', $article->category->slug) }}" class="text-decoration-none">
                                {{ $article->category->name }}
                            </a>
                        </p>
                        <p class="mb-0 text-muted">
                            <i class="fas fa-eye"></i> {{ $article->views }} views
                        </p>
                    </div>
                </div>

                <div class="article-content mb-4">
                    {!! nl2br(e($article->content)) !!}
                </div>

                @auth
                    @if(auth()->user()->id === $article->user_id)
                        <div class="btn-group" role="group">
                            <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('articles.destroy', $article->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    @endif
                @endauth
            </article>

            <hr class="my-5">

            @if($relatedArticles->count() > 0)
                <h3 class="mb-4">Artikel Terkait</h3>
                <div class="row">
                    @foreach($relatedArticles as $related)
                        <div class="col-md-4 mb-3">
                            <div class="card h-100 shadow-sm">
                                @if($related->image_url)
                                    <img src="{{ $related->image_url }}" class="card-img-top" alt="{{ $related->title }}">
                                @else
                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 150px;">
                                        <i class="fas fa-image fa-2x"></i>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <a href="{{ route('articles.show', $related->slug) }}" class="text-decoration-none">
                                            {{ Str::limit($related->title, 50) }}
                                        </a>
                                    </h5>
                                    <p class="card-text small text-muted">
                                        {{ $related->published_at->format('d M Y') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
