<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Your Posts</h2>
    </x-slot>

    <div class="p-6">
        <a href="{{ route('posts.create') }}" class="btn btn-primary">Create Post</a>
        <ul class="mt-4">
            @foreach($posts as $post)
                <li class="mb-2">
                    <strong>{{ $post->title }}</strong><br>
                    <a href="{{ route('posts.edit', $post) }}" class="text-blue-500">Edit</a>
                    <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 ml-2">Delete</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </div>
</x-app-layout>
