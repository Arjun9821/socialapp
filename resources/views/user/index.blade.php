 @extends('layouts.app')
@section('title', 'All Posts')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <h2 class="text-2xl font-bold mb-6">All Posts</h2>

    <div class="space-y-6">
        @forelse($posts as $post)
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center">
                        <img src="{{ $post->user->profile_picture ? asset('storage/app/public/posts'.$post->user->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($post->user->name) }}" 
                            class="w-12 h-12 rounded-full mr-3">
                        <div>
                            <a href="{{ route('profile.show', $post->user->id) }}" class="font-bold text-gray-800 hover:text-blue-600">
                                {{ $post->user->name }}
                            </a>
                            <p class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
                        </div>
                    </div>

                    @if($post->user_id === auth()->id())
                        <form method="POST" action="{{ route('posts.destroy', $post->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Delete this post?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    @endif
                </div>

                <p class="text-gray-800 mb-4">{{ $post->content }}</p>

                @if($post->image)
                    <img src="{{ asset('storage/'.$post->image) }}" class="w-full rounded-lg mb-4">
                @endif

                <div class="flex items-center space-x-4 text-gray-600">
                    <button onclick="likePost({{ $post->id }})" class="hover:text-blue-600">
                        <i class="fas fa-heart {{ auth()->user()->hasLikedPost($post->id) ? 'text-red-500' : '' }}"></i>
                        <span id="like-count-{{ $post->id }}">{{ $post->likesCount() }}</span>
                    </button>
                    <span><i class="fas fa-comment"></i> {{ $post->commentsCount() }}</span>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                <p class="text-gray-600">No posts available.</p>
            </div>
        @endforelse

        {{ $posts->links() }}
    </div>
</div>

@push('scripts')
<script>
function likePost(postId) {
    fetch('{{ route("likes.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': window.csrfToken
        },
        body: JSON.stringify({ post_id: postId })
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('like-count-' + postId).textContent = data.count;
    });
}
</script>
@endpush
@endsection