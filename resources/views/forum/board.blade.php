@extends('layouts.app')

@section('title', $board->name)

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <nav class="text-sm text-gray-500 mb-4">
            <a href="{{ route('forum.index') }}" class="hover:text-gray-700">Forum</a>
            <span class="mx-2">→</span>
            <span class="text-gray-900">{{ $board->name }}</span>
        </nav>
        
        <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $board->name }}</h1>
        @if($board->description)
            <p class="text-gray-600">{{ $board->description }}</p>
        @endif
    </div>

    @if($topics->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b">
                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-900">Topics</h2>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        New Topic
                    </button>
                </div>
            </div>
            
            <div class="divide-y divide-gray-200">
                @foreach($topics as $topic)
                    <div class="px-6 py-4 hover:bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                @if($topic->is_pinned)
                                    <span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full mr-2">
                                        Pinned
                                    </span>
                                @endif
                                @if($topic->is_locked)
                                    <span class="inline-block bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full mr-2">
                                        Locked
                                    </span>
                                @endif
                                
                                <h3 class="text-lg font-medium text-blue-600">
                                    <a href="#" class="hover:underline">{{ $topic->title }}</a>
                                </h3>
                                
                                <div class="text-sm text-gray-500 mt-1">
                                    Started by {{ $topic->user->name }} • {{ $topic->created_at->diffForHumans() }}
                                </div>
                            </div>
                            
                            <div class="text-right text-sm text-gray-500">
                                <div>{{ $topic->posts_count }} posts</div>
                                <div>{{ $topic->views_count }} views</div>
                                @if($topic->lastPost)
                                    <div class="text-xs">
                                        Last by {{ $topic->lastPost->user->name }}
                                        <br>{{ $topic->last_post_at->diffForHumans() }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="px-6 py-4 bg-gray-50 border-t">
                {{ $topics->links() }}
            </div>
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <p class="text-gray-600 mb-4">No topics in this board yet.</p>
            <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Create First Topic
            </button>
        </div>
    @endif
</div>
@endsection