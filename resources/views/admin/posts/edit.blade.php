@extends('partials.layout')

@section('content')
    <div class="max-w-2xl py-6">
        <h1 class="mb-6 text-2xl font-bold">Muuda postitust</h1>

        <form method="POST" action="{{ route('admin.posts.update', $post) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="label">
                    <span class="label-text">Pealkiri</span>
                </label>
                <input
                    id="title"
                    name="title"
                    type="text"
                    maxlength="255"
                    value="{{ old('title', $post->title ?? '') }}"
                    class="input input-bordered w-full @error('title') input-error @enderror"
                    required
                >
                @error('title')
                    <p class="mt-1 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="body" class="label">
                    <span class="label-text">Sisu</span>
                </label>
                <textarea
                    id="body"
                    name="body"
                    rows="10"
                    class="textarea textarea-bordered w-full @error('body') textarea-error @enderror"
                    required
                >{{ old('body', $post->body ?? '') }}</textarea>
                @error('body')
                    <p class="mt-1 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary">Salvesta muudatused</button>
                <a href="{{ route('admin.posts.index') }}" class="btn btn-ghost">Tagasi</a>
            </div>
        </form>
    </div>
@endsection
