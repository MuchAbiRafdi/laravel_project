<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Informasi login --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                </div>
            </div>

            {{-- Tombol Tambah Post --}}
            <div class="mb-4">
                <a href="{{ route('posts.create') }}" 
                   class="px-4 py-2 bg-blue-600 text-white rounded shadow hover:bg-blue-700">
                    + Tambah Post
                </a>
            </div>

            {{-- Tabel daftar Post --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <h3 class="text-lg font-bold mb-4">Daftar Post</h3>

                    <table class="w-full table-auto border">
                        <thead>
                            <tr class="bg-gray-200 dark:bg-gray-700">
                                <th class="px-4 py-2">Judul</th>
                                <th class="px-4 py-2">Konten</th>
                                <th class="px-4 py-2">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($posts as $post)
                                <tr class="border-b">
                                    <td class="px-4 py-2">{{ $post->title }}</td>
                                    <td class="px-4 py-2">{{ Str::limit($post->content, 50) }}</td>
                                    <td class="px-4 py-2">

                                        @can('update', $post)
                                            <a href="{{ route('posts.edit', $post) }}" 
                                               class="px-3 py-1 bg-yellow-500 text-white rounded">
                                                Edit
                                            </a>
                                        @endcan

                                        @can('delete', $post)
                                            <form action="{{ route('posts.destroy', $post) }}" 
                                                  method="POST" 
                                                  class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="px-3 py-1 bg-red-600 text-white rounded"
                                                        onclick="return confirm('Yakin ingin menghapus?')">
                                                    Delete
                                                </button>
                                            </form>
                                        @endcan

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
