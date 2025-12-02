@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2>{{ $post->title }}</h2>

    <p class="mt-3">{{ $post->content }}</p>

    <a href="{{ route('posts.index') }}" class="btn btn-secondary mt-3">Kembali</a>

</div>
@endsection
