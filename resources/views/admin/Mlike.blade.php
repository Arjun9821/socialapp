@extends('layouts.app')
@section('title', 'Manage Likes')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    <h1 class="text-3xl font-bold mb-8">Manage Likes</h1>

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Post</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Post Author</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($likes as $like)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <img src="{{ $like->user->profile_picture ? asset('storage/'.$like->user->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($like->user->name) }}" 
                                    class="w-10 h-10 rounded-full mr-3">
                                <span class="font-medium">{{ $like->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            {{ Str::limit($like->post->content, 50) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $like->post->user->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <i class="fas fa-heart text-red-500 mr-2"></i>
                            {{ $like->created_at->format('M d, Y') }}
                            <br>
                            <span class="text-xs text-gray-500">{{ $like->created_at->diffForHumans() }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-heart text-4xl text-gray-300 mb-2"></i>
                            <p>No likes yet</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $likes->links() }}
    </div>
</div>

@php
use Illuminate\Support\Str;
@endphp
@endsection