@extends('layouts.app')

@section('content')
<div class="mt-8">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold">Manage Videos</h2>

        <div class="flex gap-2">
            <a href="{{ route('admin.dashboard') }}"
               class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
               Back to Dashboard
            </a>

            <a href="{{ route('admin.videos.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
               Add Video
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white p-6 rounded shadow">
        <table class="min-w-full border rounded">
            <thead>
                <tr class="bg-gray-100 border-b">
                    <th class="px-4 py-2 text-left">#</th>
                    <th class="px-4 py-2 text-left">Title</th>
                    <th class="px-4 py-2 text-left">URL</th>
                    <th class="px-4 py-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($videos as $video)
                <tr class="border-b">
                    <td class="px-4 py-2">{{ $loop->iteration }}</td>
                    <td class="px-4 py-2">{{ $video->title }}</td>
                    <td class="px-4 py-2">
                        <a href="{{ $video->url }}" target="_blank" class="text-blue-600 underline">
                            View
                        </a>
                    </td>
                    <td class="px-4 py-2 flex gap-2">
                        <a href="{{ route('admin.videos.edit', $video->id) }}"
                           class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                           Edit
                        </a>

                        <form action="{{ route('admin.videos.destroy', $video->id) }}" method="POST"
                              onsubmit="return confirm('Delete this video?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td class="px-4 py-3 text-center" colspan="4">No videos found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
