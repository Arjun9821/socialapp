@extends('layouts.admin')
@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Admin Dashboard</h1>
        <div class="text-sm text-gray-600">
            <i class="fas fa-calendar mr-2"></i>{{ now()->format('l, F j, Y') }}
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Users -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white transform hover:scale-105 transition-transform">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium mb-1">Total Users</p>
                    <p class="text-3xl font-bold">{{ $dashboard['total_users'] }}</p>
                </div>
                <div class="bg-white bg-opacity-20 p-4 rounded-full">
                    <i class="fas fa-users text-3xl"></i>
                </div>
            </div>
            <a href="{{ route('admin.users.index') }}" class="mt-4 inline-block text-sm text-blue-100 hover:text-white">
                View All <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>

        <!-- Total Posts -->
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white transform hover:scale-105 transition-transform">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium mb-1">Total Posts</p>
                    <p class="text-3xl font-bold">{{ $dashboard['total_posts'] }}</p>
                </div>
                <div class="bg-white bg-opacity-20 p-4 rounded-full">
                    <i class="fas fa-file-alt text-3xl"></i>
                </div>
            </div>
            <a href="{{ route('admin.posts.index') }}" class="mt-4 inline-block text-sm text-green-100 hover:text-white">
                View All <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>

        <!-- Total Comments -->
        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg shadow-lg p-6 text-white transform hover:scale-105 transition-transform">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-medium mb-1">Total Comments</p>
                    <p class="text-3xl font-bold">{{ $dashboard['total_comments'] }}</p>
                </div>
                <div class="bg-white bg-opacity-20 p-4 rounded-full">
                    <i class="fas fa-comments text-3xl"></i>
                </div>
            </div>
            <a href="{{ route('admin.comments.index') }}" class="mt-4 inline-block text-sm text-yellow-100 hover:text-white">
                View All <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>

        <!-- Total Likes -->
        <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-lg shadow-lg p-6 text-white transform hover:scale-105 transition-transform">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm font-medium mb-1">Total Likes</p>
                    <p class="text-3xl font-bold">{{ $dashboard['total_likes'] }}</p>
                </div>
                <div class="bg-white bg-opacity-20 p-4 rounded-full">
                    <i class="fas fa-heart text-3xl"></i>
                </div>
            </div>
            <a href="{{ route('admin.likes.index') }}" class="mt-4 inline-block text-sm text-red-100 hover:text-white">
                View All <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Users -->
        <div class="bg-white rounded-lg shadow-lg">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold text-gray-800">
                        <i class="fas fa-user-plus text-blue-600 mr-2"></i>Recent Users
                    </h2>
                    <a href="{{ route('admin.users.index') }}" class="text-sm text-blue-600 hover:text-blue-800">
                        View All
                    </a>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($recentUsers as $user)
                        <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg transition">
                            <div class="flex items-center">
                                <img src="{{ $user->profile_picture ? asset('storage/'.$user->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=random' }}" 
                                    class="w-12 h-12 rounded-full mr-3 border-2 border-gray-200">
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $user->email }}</p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        <i class="fas fa-clock mr-1"></i>{{ $user->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                            <a href="{{ route('profile.show', $user->id) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                View <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    @empty
                        <p class="text-center text-gray-500 py-8">No users yet</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Posts -->
        <div class="bg-white rounded-lg shadow-lg">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold text-gray-800">
                        <i class="fas fa-newspaper text-green-600 mr-2"></i>Recent Posts
                    </h2>
                    <a href="{{ route('admin.posts.index') }}" class="text-sm text-green-600 hover:text-green-800">
                        View All
                    </a>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($recentPosts as $post)
                        <div class="p-4 border border-gray-200 rounded-lg hover:shadow-md transition">
                            <div class="flex items-start mb-2">
                                <img src="{{ $post->user->profile_picture ? asset('storage/'.$post->user->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($post->user->name).'&background=random' }}" 
                                    class="w-10 h-10 rounded-full mr-3 border-2 border-gray-200">
                                <div class="flex-1">
                                    <p class="font-semibold text-gray-800">{{ $post->user->name }}</p>
                                    <p class="text-xs text-gray-500">
                                        <i class="fas fa-clock mr-1"></i>{{ $post->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                            <p class="text-gray-700 text-sm mb-2">{{ Str::limit($post->content, 100) }}</p>
                            @if($post->image)
                                <img src="{{ asset('storage/'.$post->image) }}" class="w-full h-32 object-cover rounded-lg mb-2">
                            @endif
                            <div class="flex items-center space-x-4 text-xs text-gray-500">
                                <span><i class="fas fa-heart text-red-500 mr-1"></i>{{ $post->likes_count ?? 0 }}</span>
                                <span><i class="fas fa-comment text-blue-500 mr-1"></i>{{ $post->comments_count ?? 0 }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-500 py-8">No posts yet</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-6 bg-white rounded-lg shadow-lg p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">
            <i class="fas fa-bolt text-yellow-500 mr-2"></i>Quick Actions
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('admin.users.index') }}" class="flex flex-col items-center p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                <i class="fas fa-users text-3xl text-blue-600 mb-2"></i>
                <span class="text-sm font-medium text-gray-800">Manage Users</span>
            </a>
            <a href="{{ route('admin.posts.index') }}" class="flex flex-col items-center p-4 bg-green-50 hover:bg-green-100 rounded-lg transition">
                <i class="fas fa-file-alt text-3xl text-green-600 mb-2"></i>
                <span class="text-sm font-medium text-gray-800">Manage Posts</span>
            </a>
            <a href="{{ route('admin.comments.index') }}" class="flex flex-col items-center p-4 bg-yellow-50 hover:bg-yellow-100 rounded-lg transition">
                <i class="fas fa-comments text-3xl text-yellow-600 mb-2"></i>
                <span class="text-sm font-medium text-gray-800">Manage Comments</span>
            </a>
            <a href="{{ route('admin.likes.index') }}" class="flex flex-col items-center p-4 bg-red-50 hover:bg-red-100 rounded-lg transition">
                <i class="fas fa-heart text-3xl text-red-600 mb-2"></i>
                <span class="text-sm font-medium text-gray-800">View Likes</span>
            </a>
        </div>
    </div>
</div>

@php
use Illuminate\Support\Str;
@endphp
@endsection