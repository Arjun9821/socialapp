@extends('layouts.app')

@section('title', $user->name)

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <!-- User Info -->
    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center">
                <img src="{{ $user->profile_picture ? asset('storage/'.$user->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&size=150' }}" 
                    class="w-24 h-24 rounded-full mr-4">
                <div>
                    <h2 class="text-2xl font-bold">{{ $user->name }}</h2>
                    <p class="text-gray-600">{{ $user->email }}</p>
                    @if($user->bio)
                        <p class="text-gray-700 mt-2">{{ $user->bio }}</p>
                    @endif
                </div>
            </div>

            <div>
                @if(auth()->id() === $user->id)
                    <a href="{{ route('profile.edit') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Edit Profile
                    </a>
                @else
                    @if(auth()->user()->isFollowing($user->id))
                        <form method="POST" action="{{ route('follow.destroy') }}">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="user_id" value="{{ $user->id }}">
                            <button type="submit" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
                                Unfollow
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('follow.store') }}">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $user->id }}">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                                Follow
                            </button>
                        </form>
                    @endif
                @endif
            </div>
        </div>

        <!-- Stats -->
        <div class="flex space-x-8 text-center border-t pt-4">
            <div>
                <p class="text-2xl font-bold">{{ $user->posts->count() }}</p>
                <p class="text-gray-600">Posts</p>
            </div>
            <div>
                <p class="text-2xl font-bold">{{ $user->followers->count() }}</p>
                <p class="text-gray-600">Followers</p>
            </div>
            <div>
                <p class="text-2xl font-bold">{{ $user->following->count() }}</p>
                <p class="text-gray-600">Following</p>
            </div>
        </div>
    </div>

    <!-- User Posts -->
    <div class="space-y-6">
        <h3 class="text-xl font-bold mb-4">Posts</h3>
        @forelse($posts as $post)
            <div class="bg-white rounded-lg shadow-lg p-6">
                <p class="text-gray-800 mb-4">{{ $post->content }}</p>
                @if($post->image)
                    <img src="{{ asset('storage/'.$post->image) }}" class="w-full rounded-lg mb-4">
                @endif
                <p class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
            </div>
        @empty
            <p class="text-gray-600">No posts yet.</p>
        @endforelse

        {{ $posts->links() }}
    </div>
</div>
@endsection
