<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Post
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 p-6 rounded shadow">

                <form action="{{ route('posts.update', $post) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-gray-700 dark:text-gray-200">Judul</label>
                        <input type="text" name="title"
                               value="{{ $post->title }}"
                               class="w-full p-2 border rounded"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 dark:text-gray-200">Konten</label>
                        <textarea name="content" rows="4"
                                  class="w-full p-2 border rounded"
                                  required>{{ $post->content }}</textarea>
                    </div>

                    <button class="px-4 py-2 bg-yellow-500 text-white rounded">
                        Update
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
