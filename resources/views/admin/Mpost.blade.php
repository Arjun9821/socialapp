@extends('layouts.app')
@section('title', 'Manage Posts')

@section('content')
<div>
    <h1 class="text-3xl font-bold mb-8">Manage Posts</h1>

    <div class="space-y-4">
        @foreach($posts as $post)
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center">
                        <img src="{{ $post->user->profile_picture ? asset('storage/'.$post->user->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($post->user->name) }}" 
                            class="w-10 h-10 rounded-full mr-3">
                        <div>
                            <p class="font-semibold">{{ $post->user->name }}</p>
                            <p class="text-sm text-gray-600">{{ $post->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.posts.destroy', $post->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Delete this post?')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </div>

                <p class="text-gray-800 mb-2">{{ $post->content }}</p>
                
                @if($post->image)
                    <img src="{{ asset('storage/'.$post->image) }}" class="w-64 rounded-lg mb-2">
                @endif

                <div class="flex space-x-4 text-sm text-gray-600">
                    <span><i class="fas fa-heart"></i> {{ $post->likes_count }} likes</span>
                    <span><i class="fas fa-comment"></i> {{ $post->comments_count }} comments</span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $posts->links() }}
    </div>
</div>
@endsection