@extends('partials.layout')

@section('content')
    <article class="py-6">
        <h1 class="mb-4 text-3xl font-bold">{{ $post->title }}</h1>
        <div class="whitespace-pre-wrap">{{ $post->body }}</div>

        <a href="{{ route('home') }}" class="btn btn-ghost mt-8">Tagasi avalehele</a>
    </article>
@endsection
