@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="card-title text-primary">{{ $post->title }}</h2>
            <p class="text-muted">
                تاريخ النشر: {{ $post->created_at->format('d M Y') }} |
                بواسطة: {{ $post->user->name ?? 'مستخدم محذوف' }} |
                التصنيف: {{ $post->category->name ?? 'بدون صنف' }}
            </p>
            <hr>
            <p class="card-text">{{ $post->content }}</p>

            {{-- صور المقال --}}
            @if($post->images->count())
                <div class="row mt-3">
                    @foreach($post->images as $image)
                        <div class="col-md-4 mb-3">
                            <img src="{{ asset('storage/'.$image->path) }}" class="img-fluid rounded shadow-sm" alt="Post Image">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- التعليقات --}}
    <h4 class="mb-3 text-secondary">التعليقات</h4>
    @foreach($post->comments as $comment)
        <div class="card mb-2 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <strong>{{ $comment->user->name ?? 'مستخدم محذوف' }}</strong>
                        <p class="text-muted mb-1">{{ $comment->comment }}</p>
                        @if($comment->image)
                            <img src="{{ asset('storage/'.$comment->image->path) }}" class="img-thumbnail mt-2" style="max-width:150px;" alt="Comment Image">
                        @endif
                    </div>
                    @if(auth()->id() == $comment->user_id)
                        <form action="{{ route('comments.destroy', $comment->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endforeach

    {{-- إضافة تعليق --}}
    <div class="card mt-4">
        <div class="card-body">
            <h5 class="card-title">أضف تعليقك</h5>
            <form action="{{ route('comments.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="post_id" value="{{ $post->id }}">
                <div class="mb-3">
                    <textarea name="comment" class="form-control" rows="3" placeholder="تعليقك هنا" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">أضف صورة (اختياري)</label>
                    <input type="file" name="image" class="form-control">
                </div>
                <button type="submit" class="btn btn-success">إرسال</button>
            </form>
        </div>
    </div>
</div>
@endsection
