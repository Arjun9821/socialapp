<div class="card mb-3">
  <div class="card-body">
    <div class="d-flex justify-content-between">
      <div>
        <strong>{{ $post->user->name }}</strong>
        <div class="text-muted small">{{ $post->created_at->diffForHumans() }}</div>
      </div>
      <div>
        @if(auth()->id() !== $post->user_id)
          <form method="POST" action="{{ route('user.follow.toggle', $post->user->id) }}" style="display:inline">
            @csrf
            <button class="btn btn-sm btn-outline-secondary">
              {{ auth()->user()->isFollowing($post->user->id) ? 'Following' : 'Follow' }}
            </button>
          </form>
        @endif
      </div>
    </div>

    <p class="mt-2">{!! nl2br(e($post->content)) !!}</p>

    @if($post->image)
      <img src="{{ asset('storage/'.$post->image) }}" class="img-fluid mb-2" />
    @endif

    <div class="d-flex align-items-center">
      <form method="POST" action="{{ route('user.like.toggle', $post->id) }}" class="me-2">
        @csrf
        <button class="btn btn-sm btn-outline-primary">
          {{ $post->likes->where('user_id', auth()->id())->isNotEmpty() ? 'Unlike' : 'Like' }}
          ({{ $post->likes->count() }})
        </button>
      </form>
      <button class="btn btn-sm btn-link" data-bs-toggle="collapse" data-bs-target="#comments-{{ $post->id }}">
        Comments ({{ $post->comments->count() }})
      </button>
    </div>

    <div class="collapse mt-2" id="comments-{{ $post->id }}">
      <div class="border p-2">
        @foreach($post->comments as $comment)
          <div class="mb-2">
            <strong>{{ $comment->user->name }}</strong>:
            <span>{{ $comment->comment }}</span>
            <div class="text-muted small">{{ $comment->created_at->diffForHumans() }}</div>
          </div>
        @endforeach

        <form method="POST" action="{{ route('user.comment.store', $post->id) }}">
          @csrf
          <div class="input-group">
            <input type="text" name="comment" class="form-control" placeholder="Write a comment..." required>
            <button class="btn btn-primary" type="submit">Comment</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
