@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-4">Admin Dashboard</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-blue-50 p-4 rounded-lg">
                <div class="text-blue-600 text-sm font-medium">Total Users</div>
                <div class="text-2xl font-bold text-blue-900">{{ $stats['total_users'] }}</div>
            </div>
            
            <div class="bg-green-50 p-4 rounded-lg">
                <div class="text-green-600 text-sm font-medium">Total Boards</div>
                <div class="text-2xl font-bold text-green-900">{{ $stats['total_boards'] }}</div>
            </div>
            
            <div class="bg-yellow-50 p-4 rounded-lg">
                <div class="text-yellow-600 text-sm font-medium">Total Topics</div>
                <div class="text-2xl font-bold text-yellow-900">{{ $stats['total_topics'] }}</div>
            </div>
            
            <div class="bg-purple-50 p-4 rounded-lg">
                <div class="text-purple-600 text-sm font-medium">Total Posts</div>
                <div class="text-2xl font-bold text-purple-900">{{ $stats['total_posts'] }}</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Recent Users</h2>
                <a href="{{ route('admin.users.index') }}" class="text-blue-600 hover:underline text-sm">
                    View All
                </a>
            </div>
            
            @if($recent_users->count() > 0)
                <div class="space-y-3">
                    @foreach($recent_users as $user)
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="font-medium">{{ $user->name }}</div>
                                <div class="text-sm text-gray-500">{{ $user->email }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm text-gray-500">{{ $user->role->display_name }}</div>
                                <div class="text-xs text-gray-400">{{ $user->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">No users found.</p>
            @endif
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Recent Topics</h2>
                <a href="{{ route('admin.boards.index') }}" class="text-blue-600 hover:underline text-sm">
                    Manage Boards
                </a>
            </div>
            
            @if($recent_topics->count() > 0)
                <div class="space-y-3">
                    @foreach($recent_topics as $topic)
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="font-medium">{{ Str::limit($topic->title, 40) }}</div>
                                <div class="text-sm text-gray-500">
                                    in {{ $topic->board->name }} by {{ $topic->user->name }}
                                </div>
                            </div>
                            <div class="text-xs text-gray-400">
                                {{ $topic->created_at->diffForHumans() }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">No topics found.</p>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h2>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.boards.create') }}" 
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Create New Board
            </a>
            <a href="{{ route('admin.users.index') }}" 
               class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Manage Users
            </a>
            <a href="{{ route('admin.boards.index') }}" 
               class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">
                Manage Boards
            </a>
        </div>
    </div>
</div>
@endsection