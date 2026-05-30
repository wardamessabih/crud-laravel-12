@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <div class="mb-3">
        <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">&larr; Retour</a>
        <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">Modifier</a>
    </div>

    <article>
        <h1>{{ $post->title }}</h1>

        <p class="text-muted">
            Par {{ $post->user->name }} &middot;
            {{ $post->created_at->format('d/m/Y à H:i') }} &middot;
            <span class="badge bg-{{ $post->status === 'published' ? 'success' : ($post->status === 'draft' ? 'warning' : 'secondary') }}">
                {{ $post->status }}
            </span>
        </p>

        @if ($post->categories->count())
            <p>
                @foreach ($post->categories as $category)
                    <span class="badge bg-info">{{ $category->name }}</span>
                @endforeach
            </p>
        @endif

        @if ($post->excerpt)
            <blockquote class="blockquote">{{ $post->excerpt }}</blockquote>
        @endif

        <div class="mt-4">
            {{ nl2br(e($post->content)) }}
        </div>

        @if ($post->tags->count())
            <p class="mt-4">
                @foreach ($post->tags as $tag)
                    <span class="badge bg-dark">{{ $tag->name }}</span>
                @endforeach
            </p>
        @endif
    </article>
@endsection
