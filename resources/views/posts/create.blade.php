<x-app-layout>
    <x-slot name="header">
        <h2>Create New Post</h2>
    </x-slot>

    <div class="p-6">
        <form method="POST" action="{{ route('posts.store') }}">
            @csrf
            <div>
                <label>Title</label>
                <input type="text" name="title" class="border rounded w-full" required>
            </div>
            <div class="mt-4">
                <label>Body</label>
                <textarea name="body" class="border rounded w-full" required></textarea>
            </div>
            <div class="mt-4">
                <button class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</x-app-layout>
