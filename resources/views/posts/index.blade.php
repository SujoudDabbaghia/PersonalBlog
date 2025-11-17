@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4 text-center text-primary">جميع المقالات</h1>

    <div class="row">
        @foreach($posts as $post)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100">
                    @if($post->images->count())
                        <img src="{{ asset('storage/'.$post->images->first()->path) }}" class="card-img-top" style="height:200px; object-fit:cover;">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">
                            <a href="{{ route('posts.show', $post->id) }}" class="text-decoration-none text-dark">{{ $post->title }}</a>
                        </h5>
                        <p class="text-muted">
                            بواسطة: {{ $post->user->name ?? 'مستخدم محذوف' }} | التصنيف: {{ $post->category->name ?? 'بدون صنف' }}
                        </p>
                        <p class="card-text text-muted">{{ Str::limit($post->content, 120) }}</p>
                        <a href="{{ route('posts.show', $post->id) }}" class="btn btn-primary mt-auto">اقرأ المزيد</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $posts->links() }}
    </div>
</div>
@endsection
