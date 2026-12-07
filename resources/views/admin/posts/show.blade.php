@extends('partials.layout')

@section('content')
    <article class="py-6">
        <h1 class="mb-4 text-3xl font-bold">{{ $post->title }}</h1>
        <p class="mb-6 text-sm opacity-70">{{ $post->created_at?->format('d.m.Y H:i') }}</p>
        <div class="whitespace-pre-wrap">{{ $post->body }}</div>

        <div class="mt-8 flex gap-2">
            <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-primary">Muuda</a>
            <a href="{{ route('admin.posts.index') }}" class="btn btn-ghost">Tagasi</a>
        </div>
    </article>
@endsection
