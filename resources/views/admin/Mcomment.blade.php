@extends('layouts.app')

@php
use Illuminate\Support\Str;
@endphp

@section('title', 'Manage Comments')

@section('content')
<div>
    <h1 class="text-3xl font-bold mb-8">Manage Comments</h1>

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Comment</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Post</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($comments as $comment)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $comment->user->name }}</td>
                        <td class="px-6 py-4">{{ Str::limit($comment->content, 50) }}</td>
                        <td class="px-6 py-4">{{ Str::limit($comment->post->content, 30) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $comment->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <form method="POST" action="{{ route('admin.comments.destroy', $comment->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Delete this comment?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $comments->links() }}
    </div>
</div>
@endsection