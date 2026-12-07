@extends('partials.layout')

@section('content')
    <div class="flex items-center justify-between gap-4 py-6">
        <h1 class="text-2xl font-bold">Postitused</h1>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">Uus postitus</a>
    </div>

    <div class="overflow-x-auto">
        <table class="table table-zebra">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pealkiri</th>
                    <th>Loodud</th>
                    <th>Tegevused</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posts as $post)
                    <tr>
                        <th>{{ $post->id }}</th>
                        <td>{{ $post->title }}</td>
                        <td>{{ $post->created_at?->format('d.m.Y H:i') }}</td>
                        <td>
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('admin.posts.show', $post) }}" class="btn btn-info btn-sm">Vaata</a>
                                <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-warning btn-sm">Muuda</a>
                                <form
                                    method="POST"
                                    action="{{ route('admin.posts.destroy', $post) }}"
                                    onsubmit="return confirm('Kustutan?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-error btn-sm">Kustuta</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Postitusi veel pole.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="py-6">
        {{ $posts->links() }}
    </div>
@endsection
