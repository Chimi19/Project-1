<x-app-layout>
    <x-slot name="header">
        <h2>Edit Post</h2>
    </x-slot>

    <div class="p-6">
        <form method="POST" action="{{ route('posts.update', $post) }}">
            @csrf
            @method('PUT')
            <div>
                <label>Title</label>
                <input type="text" name="title" class="border rounded w-full" value="{{ $post->title }}" required>
            </div>
            <div class="mt-4">
                <label>Body</label>
                <textarea name="body" class="border rounded w-full" required>{{ $post->body }}</textarea>
            </div>
            <div class="mt-4">
                <button class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</x-app-layout>
