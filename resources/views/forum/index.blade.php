@extends('layouts.app')

@section('title', 'Forum Home')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Welcome to Fusion BB</h1>
        <p class="text-gray-600">A lightweight bulletin board system built with Laravel.</p>
    </div>

    @if($boards->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b">
                <h2 class="text-lg font-semibold text-gray-900">Boards</h2>
            </div>
            
            <div class="divide-y divide-gray-200">
                @foreach($boards as $board)
                    <div class="px-6 py-4 hover:bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <h3 class="text-lg font-medium text-blue-600">
                                    <a href="{{ route('board.show', $board->slug) }}" class="hover:underline">
                                        {{ $board->name }}
                                    </a>
                                </h3>
                                @if($board->description)
                                    <p class="text-gray-600 text-sm mt-1">{{ $board->description }}</p>
                                @endif
                                
                                @if($board->children->count() > 0)
                                    <div class="mt-2 space-x-2">
                                        @foreach($board->children as $child)
                                            <a href="{{ route('board.show', $child->slug) }}" 
                                               class="inline-block text-sm text-blue-500 hover:underline">
                                                {{ $child->name }}
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            
                            <div class="text-right text-sm text-gray-500">
                                <div>{{ $board->topics_count }} topics</div>
                                <div>{{ $board->posts_count }} posts</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <p class="text-gray-600">No boards available. Please contact an administrator.</p>
        </div>
    @endif
</div>
@endsection