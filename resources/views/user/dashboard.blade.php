@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <!-- Create Post -->
    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
        <h2 class="text-2xl font-bold mb-4">Create Post</h2>
        <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
            @csrf
            <textarea name="content" rows="3" 
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 mb-3"
                placeholder="What's on your mind?" required></textarea>

            <div class="mb-3">
                <input type="file" name="image" accept="image/*" class="text-sm">
            </div>

            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                <i class="fas fa-paper-plane mr-2"></i> Post
            </button>
        </form>
    </div>

    <!-- Posts Feed -->
    <div class="space-y-6">
        @forelse($posts as $post)
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center mb-4">
                    <!-- Profile Avatar -->
                    <img src="{{ $post->user->profile_picture ? asset('storage/'.$post->user->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($post->user->name).'&size=150' }}" 
                        class="w-12 h-12 rounded-full mr-3">
                    <div>
                        <a href="{{ route('profile.show', $post->user->id) }}" class="font-bold text-gray-800 hover:text-blue-600">
                            {{ $post->user->name }}
                        </a>
                        <p class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
                    </div>
                </div>

                <!-- Post Content -->
                <p class="text-gray-800 mb-4">{{ $post->content }}</p>

                <!-- Post Image -->
                @if($post->image)
    <img src="{{ asset('storage/'.$post->image) }}" 
         class="w-full rounded-lg mb-4" 
         alt="Post image">
@endif

<div class="flex items-center space-x-4 mb-4 text-gray-600">
    <button onclick="likePost({{ $post->id }})" class="hover:text-blue-600 transition">
        <i class="fas fa-heart {{ auth()->user()->hasLikedPost($post->id) ? 'text-red-500' : '' }}"></i>
        <span id="like-count-{{ $post->id }}">{{ $post->likesCount() }}</span>
    </button>
    <span>
        <i class="fas fa-comment"></i> {{ $post->commentsCount() }}
    </span>
</div>

                <!-- Comments -->
                <div class="border-t pt-4">
                    <form method="POST" action="{{ route('comments.store') }}" class="mb-4">
                        @csrf
                        <input type="hidden" name="post_id" value="{{ $post->id }}">
                        <div class="flex">
                            <input type="text" name="content" 
                                class="flex-1 px-3 py-2 border rounded-l-lg focus:outline-none"
                                placeholder="Add a comment..." required>
                            <button type="submit" class="bg-blue-600 text-white px-4 rounded-r-lg hover:bg-blue-700">
                                Post
                            </button>
                        </div>
                    </form>

                    @foreach($post->comments->take(3) as $comment)
                        <div class="flex items-start mb-3">
                            <img src="{{ $comment->user->profile_picture ? asset('storage/'.$comment->user->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($comment->user->name) }}" 
                                class="w-8 h-8 rounded-full mr-2">
                            <div class="flex-1 bg-gray-100 rounded-lg px-3 py-2">
                                <p class="font-semibold text-sm">{{ $comment->user->name }}</p>
                                <p class="text-sm">{{ $comment->content }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                <p class="text-gray-600">No posts yet. Start following people or create your first post!</p>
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
