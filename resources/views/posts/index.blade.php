@extends('layouts.app')

@extends('layouts.app')

@section('content')
    <h1>Daftar Post</h1>
<div class="container mt-4">

    <div class="d-flex justify-content-between">
        <h2>Daftar Post</h2>

        <a href="{{ route('posts.create') }}" class="btn btn-success">
            Tambah Post
        </a>
    </div>

    <table class="table table-striped mt-4">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Konten</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($posts as $post)
                <tr>
                    <td>{{ $post->title }}</td>
                    <td>{{ Str::limit($post->content, 60) }}</td>

                    <td>
                        <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('posts.destroy', $post) }}"
                              method="POST"
                              style="display:inline-block">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin hapus?')">
                                Hapus
                            </button>

                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>

    </table>

</div>
@endsection
