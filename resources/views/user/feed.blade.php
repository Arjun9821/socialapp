@extends('layouts.app')
@section('content')
<h3>Feed</h3>
<div class="mb-3"><a class="btn btn-primary" href="{{ route('user.posts.create') }}">Create Post</a></div>

@foreach($posts as $post)
  <div class="card mb-3">
    <div class="card-body">
      <strong>{{ $post->user->name }}</strong>
      <div class="text-muted small">{{ $post->created_at->diffForHumans() }}</div>
      <p class="mt-2">{!! nl2br(e($post->content)) !!}</p>
      @if($post->image)<img src="{{ asset('storage/'.$post->image) }}" class="img-fluid mb-2" />@endif
    </div>
    <div class="card-footer">
      <form method="POST" action="{{ route('user.like.toggle', $post->id) }}" class="d-inline">@csrf
          <button class="btn btn-sm btn-outline-primary">
              {{ $post->likes->where('user_id', auth()->id())->isNotEmpty() ? 'Unlike' : 'Like' }} ({{ $post->likes->count() }})
          </button>
      </form>

      <button class="btn btn-sm btn-link" data-bs-toggle="collapse" data-bs-target="#comments-{{ $post->id }}">Comments ({{ $post->comments->count() }})</button>

      <div class="collapse mt-2" id="comments-{{ $post->id }}">
        <div class="border p-2">
          @foreach($post->comments as $comment)
            <div class="mb-2"><strong>{{ $comment->user->name }}</strong>: {{ $comment->content }}</div>
          @endforeach

          <form method="POST" action="{{ route('user.comment.store', $post->id) }}">
            @csrf
            <div class="input-group">
              <input type="text" name="content" class="form-control" placeholder="Write a comment..." required>
              <button class="btn btn-primary">Comment</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endforeach

{{ $posts->links() }}
@endsection
